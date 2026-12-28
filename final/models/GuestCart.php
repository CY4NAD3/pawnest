<?php
// models/GuestCart.php - MODEL: the cart of a visitor who is not logged in.
// It lives in the SESSION: $_SESSION["guest_cart"] = [product_id => quantity].
// Names, prices and stock still come from the database. The function names are
// the same as in Cart.php, so the controller can use either one.
class GuestCart
{
    private mysqli $conn;

    public function __construct(mysqli $conn)
    {
        $this->conn = $conn;
        if (!isset($_SESSION["guest_cart"])) {
            $_SESSION["guest_cart"] = [];
        }
    }

    public function items(): array
    {
        $items = [];
        foreach ($_SESSION["guest_cart"] as $productId => $quantity) {
            $row = $this->product($productId);
            if ($row) {
                $row["quantity"] = $quantity;
                $items[] = Cart::makeItem($row);
            }
        }
        return $items;
    }

    public function count(): int
    {
        return array_sum($_SESSION["guest_cart"]);
    }

    // returns an error message, or "" when the product was added
    public function add(int $productId): string
    {
        return $this->setQuantity($productId, ($_SESSION["guest_cart"][$productId] ?? 0) + 1);
    }

    // quantity 0 removes the item. Returns an error message or ""
    public function setQuantity(int $productId, int $quantity): string
    {
        if ($quantity < 1) {
            $this->remove($productId);
            return "";
        }
        $product = $this->product($productId);
        if (!$product) {
            return "This item is not available.";
        }
        if ($quantity > $product["stock"]) {
            return "Only " . $product["stock"] . " in stock.";
        }
        $_SESSION["guest_cart"][$productId] = $quantity;
        return "";
    }

    public function remove(int $productId): void
    {
        unset($_SESSION["guest_cart"][$productId]);
    }

    // drop sold-out items and lower quantities that are above the stock.
    // Returns a message for the customer, or "" when nothing changed
    public function fixStock(): string
    {
        $changed = false;
        foreach ($_SESSION["guest_cart"] as $productId => $quantity) {
            $product = $this->product($productId);
            if (!$product) {
                $this->remove($productId);
                $changed = true;
            } elseif ($quantity > $product["stock"]) {
                $_SESSION["guest_cart"][$productId] = (int) $product["stock"];
                $changed = true;
            }
        }
        return $changed ? Cart::CHANGED : "";
    }

    // after login: copy the session cart into the database, then empty the session cart
    public function moveTo(Cart $cart, int $userId): void
    {
        foreach ($_SESSION["guest_cart"] as $productId => $quantity) {
            for ($i = 0; $i < $quantity; $i++) {
                if ($cart->add($userId, $productId) !== "") {
                    break;                             // no more stock
                }
            }
        }
        $_SESSION["guest_cart"] = [];
    }

    // one product that can be bought now, or null
    private function product(int $id): ?array
    {
        $result = $this->conn->execute_query(
            "SELECT p.product_id, p.name, p.price, p.image, p.stock, c.name AS category, c.type AS type
             FROM products p JOIN categories c ON c.category_id = p.category_id
             WHERE p.product_id = ? AND p.status = 'approved' AND p.stock > 0", [$id]);
        return $result->fetch_assoc() ?: null;
    }
}
