<?php
// models/Cart.php - MODEL: the cart is kept in the database (table cart_items).
// The cart stores only product id and quantity. Prices are always read from products.
class Cart
{
    private mysqli $conn;
    public const DELIVERY_FEE = 100;
    public const CHANGED = "Some items sold out or have less stock now, so your cart was updated.";

    public function __construct(mysqli $conn)
    {
        $this->conn = $conn;
    }

    // items with their real prices, only products that can still be bought
    public function items(int $userId): array
    {
        $sql = "SELECT p.product_id, p.name, p.price, p.image, p.stock, c.name AS category, c.type AS type, ci.quantity
                FROM cart_items ci
                JOIN products p ON p.product_id = ci.product_id
                JOIN categories c ON c.category_id = p.category_id
                WHERE ci.user_id = ? AND p.status = 'approved' AND p.stock > 0
                ORDER BY ci.cart_item_id";
        $result = $this->conn->execute_query($sql, [$userId]);
        $items = [];
        foreach ($result->fetch_all(MYSQLI_ASSOC) as $row) {
            $items[] = self::makeItem($row);
        }
        return $items;
    }

    // one database row -> one cart item for the JSON (also used by GuestCart)
    public static function makeItem(array $row): array
    {
        return [
            "id"         => (int) $row["product_id"],
            "name"       => $row["name"],
            "category"   => $row["category"],
            "type"       => $row["type"],
            "image"      => $row["image"] !== "" ? $row["image"] : "PawNest_Assets/logo/logo-icon.svg",
            "price"      => (int) $row["price"],
            "stock"      => (int) $row["stock"],
            "quantity"   => (int) $row["quantity"],
            "line_total" => (int) $row["price"] * (int) $row["quantity"]
        ];
    }

    // drop sold-out items and lower quantities that are above the stock.
    // Returns a message for the customer, or "" when nothing changed
    public function fixStock(int $userId): string
    {
        $this->conn->execute_query(
            "DELETE ci FROM cart_items ci JOIN products p ON p.product_id = ci.product_id
             WHERE ci.user_id = ? AND (p.status <> 'approved' OR p.stock < 1)", [$userId]);
        $changed = $this->conn->affected_rows;
        $this->conn->execute_query(
            "UPDATE cart_items ci JOIN products p ON p.product_id = ci.product_id
             SET ci.quantity = p.stock WHERE ci.user_id = ? AND ci.quantity > p.stock", [$userId]);
        $changed += $this->conn->affected_rows;
        return $changed > 0 ? self::CHANGED : "";
    }

    public function count(int $userId): int
    {
        $result = $this->conn->execute_query("SELECT COALESCE(SUM(quantity), 0) FROM cart_items WHERE user_id = ?", [$userId]);
        return (int) $result->fetch_row()[0];
    }

    // returns an error message, or "" when the product was added
    public function add(int $userId, int $productId): string
    {
        $result = $this->conn->execute_query(
            "SELECT stock FROM products WHERE product_id = ? AND status = 'approved'", [$productId]);
        $product = $result->fetch_assoc();
        if (!$product || $product["stock"] < 1) {
            return "This item is not available.";
        }

        $result = $this->conn->execute_query("SELECT quantity FROM cart_items WHERE user_id = ? AND product_id = ?", [$userId, $productId]);
        $row = $result->fetch_assoc();

        if ($row) {
            if ($row["quantity"] + 1 > $product["stock"]) {
                return "Only " . $product["stock"] . " in stock.";
            }
            $result = $this->conn->execute_query("UPDATE cart_items SET quantity = quantity + 1 WHERE user_id = ? AND product_id = ?", [$userId, $productId]);
        } else {
            $result = $this->conn->execute_query("INSERT INTO cart_items (user_id, product_id, quantity) VALUES (?, ?, 1)", [$userId, $productId]);
        }
        return "";
    }

    // quantity 0 removes the item. Returns an error message or ""
    public function setQuantity(int $userId, int $productId, int $quantity): string
    {
        if ($quantity < 1) {
            $this->remove($userId, $productId);
            return "";
        }
        $result = $this->conn->execute_query("SELECT stock FROM products WHERE product_id = ? AND status = 'approved'", [$productId]);
        $product = $result->fetch_assoc();
        if (!$product) {
            return "This item is not available.";
        }
        if ($quantity > $product["stock"]) {
            return "Only " . $product["stock"] . " in stock.";
        }
        $result = $this->conn->execute_query("UPDATE cart_items SET quantity = ? WHERE user_id = ? AND product_id = ?", [$quantity, $userId, $productId]);
        return "";
    }

    public function remove(int $userId, int $productId): void
    {
        $result = $this->conn->execute_query("DELETE FROM cart_items WHERE user_id = ? AND product_id = ?", [$userId, $productId]);
    }
}
