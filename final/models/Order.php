<?php
// models/Order.php - MODEL: orders, delivery steps, rider work. It prints nothing.
class Order
{
    private mysqli $conn;

    // the order of a delivery: the rider moves it one step at a time
    public const NEXT_STEP = [
        "ready"            => "picked_up",
        "picked_up"        => "out_for_delivery",
        "out_for_delivery" => "delivered"
    ];
    public const STATUSES = ["pending", "processing", "ready", "picked_up", "out_for_delivery", "delivered", "cancelled"];

    // The text part used in order lists: "Golden Pup, Dog Food 5kg × 2".
    private const ITEM_LIST = "GROUP_CONCAT(CONCAT(p.name, IF(oi.quantity > 1, CONCAT(' × ', oi.quantity), '')) ORDER BY oi.order_item_id SEPARATOR ', ')";
    private const RIDER_ACTIVE_ITEMS = "GROUP_CONCAT(CONCAT(p.name, IF(c.name = 'Cats', ' (cat)', ''), IF(oi.quantity > 1, CONCAT(' × ', oi.quantity), '')) ORDER BY oi.order_item_id SEPARATOR ', ')";
    private const RIDER_HISTORY_ITEMS = "GROUP_CONCAT(CONCAT(p.name, IF(c.name = 'Dogs', CONCAT(' (', p.breed, ')'), IF(c.name = 'Cats', ' (cat)', '')), IF(oi.quantity > 1, CONCAT(' × ', oi.quantity), '')) ORDER BY oi.order_item_id SEPARATOR ', ')";

    public function __construct(mysqli $conn)
    {
        $this->conn = $conn;
    }

    // ---------- checkout ----------
    // Everything happens inside ONE transaction: if any step fails, nothing is saved.
    // returns [ orderId, error ]
    public function create(int $userId, string $type, string $address): array
    {
        $this->conn->begin_transaction();
        try {
            $result = $this->conn->execute_query(
                "SELECT p.product_id, p.name, p.price, p.stock, p.status, ci.quantity
                 FROM cart_items ci JOIN products p ON p.product_id = ci.product_id
                 WHERE ci.user_id = ?", [$userId]);
            $rows = $result->fetch_all(MYSQLI_ASSOC);
            if (count($rows) === 0) {
                $this->conn->rollback();
                return [0, "Your cart is empty."];
            }

            $total = 0;
            foreach ($rows as $r) {
                if ($r["status"] !== "approved" || $r["stock"] < $r["quantity"]) {
                    $this->conn->rollback();
                    return [0, $r["name"] . " is no longer available in that quantity."];
                }
                $total += $r["price"] * $r["quantity"];      // price from the database, not from the browser
            }
            if ($type === "home") {
                $total += Cart::DELIVERY_FEE;
            }

            $result = $this->conn->execute_query(
                "INSERT INTO orders (customer_id, delivery_type, delivery_address, total_amount) VALUES (?, ?, ?, ?)", [$userId, $type, $address, $total]);
            $orderId = (int) $this->conn->insert_id;

            foreach ($rows as $r) {
                $result = $this->conn->execute_query(
                    "INSERT INTO order_items (order_id, product_id, quantity, unit_price) VALUES (?, ?, ?, ?)", [$orderId, $r["product_id"], $r["quantity"], $r["price"]]);

                $result = $this->conn->execute_query("UPDATE products SET stock = stock - ? WHERE product_id = ? AND stock >= ?", [$r["quantity"], $r["product_id"], $r["quantity"]]);
            }

            $result = $this->conn->execute_query("DELETE FROM cart_items WHERE user_id = ?", [$userId]);

            $this->conn->commit();
            return [$orderId, ""];
        } catch (mysqli_sql_exception $e) {
            $this->conn->rollback();
            error_log($e->getMessage());
            return [0, "The order could not be saved. Please try again."];
        }
    }

    // ---------- customer ----------
    public function forCustomer(int $userId): array
    {
        $result = $this->conn->execute_query(
            "SELECT o.order_id, o.created_at, o.total_amount, o.status, o.delivery_type, " . self::ITEM_LIST . " AS items
             FROM orders o JOIN order_items oi ON oi.order_id = o.order_id
             JOIN products p ON p.product_id = oi.product_id
             WHERE o.customer_id = ? GROUP BY o.order_id ORDER BY o.order_id DESC", [$userId]);
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    // ---------- seller ----------
    // orders that contain this seller's items (only his own items are listed)
    public function forSeller(int $sellerId): array
    {
        $result = $this->conn->execute_query(
            "SELECT o.order_id, o.created_at, o.status, o.delivery_type, u.name AS customer, " . self::ITEM_LIST . " AS items
             FROM orders o JOIN order_items oi ON oi.order_id = o.order_id
             JOIN products p ON p.product_id = oi.product_id
             JOIN users u ON u.user_id = o.customer_id
             WHERE p.seller_id = ? GROUP BY o.order_id, u.name, o.created_at, o.status, o.delivery_type
             ORDER BY o.order_id DESC", [$sellerId]);
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function sales(int $sellerId): array
    {
        $result = $this->conn->execute_query(
            "SELECT COALESCE(SUM(oi.unit_price * oi.quantity), 0) AS total, COALESCE(SUM(oi.quantity), 0) AS items
             FROM order_items oi JOIN products p ON p.product_id = oi.product_id
             JOIN orders o ON o.order_id = oi.order_id
             WHERE p.seller_id = ? AND o.status = 'delivered'
             AND MONTH(o.created_at) = MONTH(NOW()) AND YEAR(o.created_at) = YEAR(NOW())", [$sellerId]);
        $row = $result->fetch_assoc();
        return ["total" => (int) $row["total"], "items" => (int) $row["items"]];
    }

    public function markReady(int $orderId, int $sellerId): bool
    {
        // is one of the items in this order his?
        $result = $this->conn->execute_query(
            "SELECT COUNT(*) FROM order_items oi JOIN products p ON p.product_id = oi.product_id
             WHERE oi.order_id = ? AND p.seller_id = ?", [$orderId, $sellerId]);
        if ($result->fetch_row()[0] == 0) {
            return false;
        }
        $result = $this->conn->execute_query(
            "UPDATE orders SET status = 'ready' WHERE order_id = ? AND status IN ('pending', 'processing')", [$orderId]);
        return $this->conn->affected_rows > 0;
    }

    // ---------- admin ----------
    public function all(): array
    {
        return $this->conn->query(
            "SELECT o.order_id, o.created_at, o.total_amount, o.status, o.delivery_type, o.delivery_address, o.rider_id,
                    u.name AS customer, r.name AS rider, " . self::ITEM_LIST . " AS items
             FROM orders o JOIN users u ON u.user_id = o.customer_id
             LEFT JOIN users r ON r.user_id = o.rider_id
             JOIN order_items oi ON oi.order_id = o.order_id
             JOIN products p ON p.product_id = oi.product_id
             GROUP BY o.order_id, u.name, r.name ORDER BY o.order_id DESC")->fetch_all(MYSQLI_ASSOC);
    }

    public function revenue(): int
    {
        return (int) $this->conn->query("SELECT COALESCE(SUM(total_amount), 0) FROM orders WHERE status = 'delivered'")->fetch_row()[0];
    }

    public function setStatus(int $id, string $status): bool
    {
        if (!in_array($status, self::STATUSES, true)) {
            return false;
        }
        $sql = "UPDATE orders SET status = ?, delivered_at = " . ($status === "delivered" ? "NOW()" : "NULL") . " WHERE order_id = ?";
        $result = $this->conn->execute_query($sql, [$status, $id]);
        return $this->conn->affected_rows > 0;
    }

    // $riderId 0 means "unassign". Only an active rider can be assigned
    public function assignRider(int $orderId, int $riderId): bool
    {
        if ($riderId > 0) {
            $result = $this->conn->execute_query("SELECT user_id FROM users WHERE user_id = ? AND role = 'rider' AND status = 'active'", [$riderId]);
            if (!$result->fetch_assoc()) {
                return false;
            }
        }
        $result = $this->conn->execute_query("UPDATE orders SET rider_id = ? WHERE order_id = ? AND status NOT IN ('delivered', 'cancelled')", [$riderId > 0 ? $riderId : null, $orderId]);
        return $this->conn->affected_rows > 0;
    }

    // ---------- rider ----------
    public function activeForRider(int $riderId): array
    {
        $result = $this->conn->execute_query(
            "SELECT o.order_id, o.delivery_address, o.status, u.name AS customer, u.phone,
                    MAX(c.type = 'pet') AS has_pet, " . self::RIDER_ACTIVE_ITEMS . " AS items
             FROM orders o JOIN users u ON u.user_id = o.customer_id
             JOIN order_items oi ON oi.order_id = o.order_id
             JOIN products p ON p.product_id = oi.product_id
             JOIN categories c ON c.category_id = p.category_id
             WHERE o.rider_id = ? AND o.status NOT IN ('delivered', 'cancelled')
             GROUP BY o.order_id, u.name, u.phone ORDER BY o.order_id", [$riderId]);
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function historyForRider(int $riderId): array
    {
        $result = $this->conn->execute_query(
            "SELECT o.order_id, o.delivery_address, o.delivered_at, o.total_amount, " . self::RIDER_HISTORY_ITEMS . " AS items
             FROM orders o JOIN order_items oi ON oi.order_id = o.order_id
             JOIN products p ON p.product_id = oi.product_id
             JOIN categories c ON c.category_id = p.category_id
             WHERE o.rider_id = ? AND o.status = 'delivered'
             GROUP BY o.order_id ORDER BY o.delivered_at DESC", [$riderId]);
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    // the three number boxes of the rider pages
    public function riderStats(int $riderId): array
    {
        $result = $this->conn->execute_query(
            "SELECT COUNT(*) AS total,
                    COALESCE(SUM(o.status = 'delivered'), 0) AS delivered,
                    COALESCE(SUM(o.status = 'delivered' AND DATE(o.delivered_at) = CURDATE()), 0) AS today,
                    COALESCE(SUM(o.status = 'delivered' AND o.delivered_at >= NOW() - INTERVAL 7 DAY), 0) AS week
             FROM orders o WHERE o.rider_id = ? AND o.status <> 'cancelled'", [$riderId]);
        $r = $result->fetch_assoc();
        return [
            "assigned"  => (int) $r["total"] - (int) $r["delivered"] + (int) $r["today"],
            "delivered" => (int) $r["delivered"],
            "today"     => (int) $r["today"],
            "week"      => (int) $r["week"],
            "pending"   => (int) $r["total"] - (int) $r["delivered"]
        ];
    }

    // move one order one step forward. Returns the new status or ""
    public function advance(int $orderId, int $riderId): string
    {
        $result = $this->conn->execute_query("SELECT status FROM orders WHERE order_id = ? AND rider_id = ?", [$orderId, $riderId]);
        $row = $result->fetch_assoc();
        if (!$row || !isset(self::NEXT_STEP[$row["status"]])) {
            return "";
        }
        $new = self::NEXT_STEP[$row["status"]];
        $this->setStatus($orderId, $new);
        return $new;
    }
}
