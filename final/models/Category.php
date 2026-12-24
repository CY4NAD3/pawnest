<?php
// models/Category.php - MODEL: product categories
class Category
{
    private mysqli $conn;

    public function __construct(mysqli $conn)
    {
        $this->conn = $conn;
    }

    public function all(): array
    {
        return $this->conn->query("SELECT category_id, name, type FROM categories ORDER BY category_id")->fetch_all(MYSQLI_ASSOC);
    }

    // $type is "pet" or "supply"
    public function ofType(string $type): array
    {
        $result = $this->conn->execute_query("SELECT category_id, name, type FROM categories WHERE type = ? ORDER BY category_id", [$type]);
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function find(int $id): ?array
    {
        $result = $this->conn->execute_query("SELECT category_id, name, type FROM categories WHERE category_id = ?", [$id]);
        return $result->fetch_assoc() ?: null;
    }

    // returns an error message, or "" when the category was added
    public function add(string $name, string $type): string
    {
        $name = clean($name);
        if ($name === "" || strlen($name) > 35) {
            return "Category name must be 1 to 35 characters.";
        }
        if (!preg_match("/^[A-Za-z ]+$/", $name)) {
            return "Only letters and spaces are allowed.";
        }
        if (!in_array($type, ["pet", "supply"], true)) {
            return "Choose pet or supply.";
        }
        $result = $this->conn->execute_query("SELECT category_id FROM categories WHERE name = ?", [$name]);
        if ($result->fetch_assoc()) {
            return "This category already exists.";
        }
        $result = $this->conn->execute_query("INSERT INTO categories (name, type) VALUES (?, ?)", [$name, $type]);
        return "";
    }

    // a category that still has listings cannot be removed
    public function remove(int $id): string
    {
        $result = $this->conn->execute_query("SELECT COUNT(*) FROM products WHERE category_id = ? AND status <> 'removed'", [$id]);
        if ($result->fetch_row()[0] > 0) {
            return "This category still has listings.";
        }
        try {
            $this->conn->execute_query("DELETE FROM categories WHERE category_id = ?", [$id]);
        } catch (mysqli_sql_exception $e) {
            return "This category is used by old orders and cannot be removed.";
        }
        return "";
    }
}
