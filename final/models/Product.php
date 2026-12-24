<?php
// models/Product.php - MODEL: pets and supplies. It prints nothing.
class Product
{
    private mysqli $conn;

    public function __construct(mysqli $conn)
    {
        $this->conn = $conn;
    }

    // 3 months stays "3 mo", 24 months becomes "2 yr"
    public static function ageText(?int $months): string
    {
        if ($months === null) {
            return "";
        }
        if ($months < 12) {
            return $months . " mo";
        }
        return floor($months / 12) . " yr";
    }

    // one row of the database -> the small array the pages need
    public static function card(array $row): array
    {
        if ($row["type"] === "pet") {
            $info = $row["breed"] . " · " . self::ageText($row["age_months"]);
        } else {
            $info = $row["description"];
        }
        return [
            "id"       => (int) $row["product_id"],
            "name"     => $row["name"],
            "info"     => $info,
            "price"    => (int) $row["price"],
            "image"    => $row["image"] !== "" ? $row["image"] : "PawNest_Assets/logo/logo-icon.svg",
            "category" => $row["category"],
            "type"     => $row["type"]
        ];
    }

    private const SELECT = "SELECT p.*, c.name AS category, c.type AS type
                            FROM products p JOIN categories c ON c.category_id = p.category_id";

    // ---------- shop: filters, search, sort, pages ----------
    // returns [ cards, total ]
    public function search(array $f, int $page, int $perPage): array
    {
        $where  = ["p.status = 'approved'", "p.stock > 0", "p.price BETWEEN ? AND ?"];
        $values = [$f["min"], $f["max"]];

        if ($f["category"] !== "") {
            $where[] = "c.name = ?";
            $values[] = $f["category"];
        }
        if ($f["type"] !== "") {
            $where[] = "c.type = ?";
            $values[] = $f["type"];
        }
        // supplies have no age, so only pets are checked
        if ($f["age"] === "young") {
            $where[] = "(c.type = 'supply' OR p.age_months < 12)";
        } elseif ($f["age"] === "adult") {
            $where[] = "(c.type = 'supply' OR p.age_months >= 12)";
        }
        if ($f["q"] !== "") {
            $where[] = "(p.name LIKE ? OR p.breed LIKE ? OR c.name LIKE ? OR p.description LIKE ?)";
            $like = "%" . $f["q"] . "%";
            array_push($values, $like, $like, $like, $like);
        }

        // allow-list: a column name can never be a placeholder (Week 13)
        $sorts = ["price-low" => "p.price ASC", "price-high" => "p.price DESC", "name" => "p.name ASC"];
        $order = $sorts[$f["sort"]] ?? $sorts["price-low"];

        $from = " FROM products p JOIN categories c ON c.category_id = p.category_id WHERE " . implode(" AND ", $where);

        $result = $this->conn->execute_query("SELECT COUNT(*)" . $from, $values);
        $total = (int) $result->fetch_row()[0];

        $offset = ($page - 1) * $perPage;
        $result = $this->conn->execute_query(
            "SELECT p.*, c.name AS category, c.type AS type" . $from . " ORDER BY " . $order . ", p.product_id LIMIT ? OFFSET ?", array_merge($values, [$perPage, $offset]));

        $cards = [];
        foreach ($result->fetch_all(MYSQLI_ASSOC) as $row) {
            $cards[] = self::card($row);
        }
        return [$cards, $total];
    }

    public function featured(): array
    {
        $rows = $this->conn->query(
            self::SELECT . " WHERE p.status = 'approved' AND p.stock > 0 AND c.type = 'pet'
                             ORDER BY p.product_id LIMIT 4")->fetch_all(MYSQLI_ASSOC);
        $cards = [];
        foreach ($rows as $row) {
            $cards[] = self::card($row);
        }
        return $cards;
    }

    public function find(int $id): ?array
    {
        $result = $this->conn->execute_query(self::SELECT . " WHERE p.product_id = ?", [$id]);
        return $result->fetch_assoc() ?: null;
    }

    // ---------- seller ----------
    public function ofSeller(int $sellerId): array
    {
        $result = $this->conn->execute_query(self::SELECT . " WHERE p.seller_id = ? AND p.status <> 'removed' ORDER BY p.product_id DESC", [$sellerId]);
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    // returns [ $clean, $errors ]
    public function validate(array $input, array $categories): array
    {
        $clean = [
            "name"        => clean($input["name"] ?? ""),
            "category_id" => clean($input["category_id"] ?? ""),
            "breed"       => clean($input["breed"] ?? ""),
            "age_months"  => clean($input["age_months"] ?? ""),
            "price"       => clean($input["price"] ?? ""),
            "stock"       => clean($input["stock"] ?? ""),
            "description" => clean($input["description"] ?? "")
        ];
        $errors = [];
        $type = "";

        if ($clean["name"] === "") {
            $errors["name"] = "Product name is required.";
        } elseif (strlen($clean["name"]) > 60) {
            $errors["name"] = "Name must be 60 characters or less.";
        }

        // the category must be one of the real ones (a whitelist)
        foreach ($categories as $c) {
            if ((string) $c["category_id"] === $clean["category_id"]) {
                $type = $c["type"];
            }
        }
        if ($clean["category_id"] === "") {
            $errors["category"] = "Please select a category.";
        } elseif ($type === "") {
            $errors["category"] = "Invalid category.";
        }

        $options = ["options" => ["min_range" => 1, "max_range" => 1000000]];
        if (filter_var($clean["price"], FILTER_VALIDATE_INT, $options) === false) {
            $errors["price"] = "Enter a valid price (1 to 1,000,000).";
        }
        if (filter_var($clean["stock"], FILTER_VALIDATE_INT, ["options" => ["min_range" => 1, "max_range" => 1000]]) === false) {
            $errors["stock"] = "Stock must be a whole number from 1 to 1000.";
        }

        if ($type === "pet") {
            if ($clean["breed"] === "" || strlen($clean["breed"]) > 60) {
                $errors["breed"] = "Breed is required (60 characters or less).";
            }
            if (filter_var($clean["age_months"], FILTER_VALIDATE_INT, ["options" => ["min_range" => 0, "max_range" => 300]]) === false) {
                $errors["age"] = "Age in months must be a whole number (0 to 300).";
            }
        } else {
            $clean["breed"] = "";
            $clean["age_months"] = "";
        }
        if (strlen($clean["description"]) > 255) {
            $errors["description"] = "Description must be 255 characters or less.";
        }
        return [$clean, $errors];
    }

    // a new listing always starts as pending: only the admin approves
    public function create(int $sellerId, array $clean, string $image): int
    {
        $sql = "INSERT INTO products (seller_id, category_id, name, breed, age_months, price, stock, description, image, status)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, 'pending')";
        $result = $this->conn->execute_query($sql, [
            $sellerId, $clean["category_id"], $clean["name"], $clean["breed"],
            $clean["age_months"] === "" ? null : $clean["age_months"],
            $clean["price"], $clean["stock"], $clean["description"], $image
        ]);
        return (int) $this->conn->insert_id;
    }

    // an edit sends the listing back to the admin (status = pending again)
    // $image "" keeps the old picture. The WHERE seller_id stops editing someone else's listing
    public function update(int $id, int $sellerId, array $clean, string $image): bool
    {
        $sql = "UPDATE products SET category_id = ?, name = ?, breed = ?, age_months = ?, price = ?,
                       stock = ?, description = ?, status = 'pending'";
        $values = [
            $clean["category_id"], $clean["name"], $clean["breed"],
            $clean["age_months"] === "" ? null : $clean["age_months"],
            $clean["price"], $clean["stock"], $clean["description"]
        ];
        if ($image !== "") {
            $sql .= ", image = ?";
            $values[] = $image;
        }
        $sql .= " WHERE product_id = ? AND seller_id = ? AND status <> 'removed'";
        array_push($values, $id, $sellerId);
        $result = $this->conn->execute_query($sql, $values);
        return $this->conn->affected_rows > 0;
    }

    // "delete" hides the listing but keeps old orders working
    public function remove(int $id, int $sellerId): bool
    {
        $result = $this->conn->execute_query("UPDATE products SET status = 'removed' WHERE product_id = ? AND seller_id = ?", [$id, $sellerId]);
        return $this->conn->affected_rows > 0;
    }

    public function counts(int $sellerId): array
    {
        $result = $this->conn->execute_query(
            "SELECT SUM(status = 'approved') AS approved, SUM(status = 'pending') AS pending
             FROM products WHERE seller_id = ?", [$sellerId]);
        $row = $result->fetch_assoc();
        return ["approved" => (int) $row["approved"], "pending" => (int) $row["pending"]];
    }

    // ---------- admin ----------
    public function allForAdmin(): array
    {
        return $this->conn->query(
            "SELECT p.product_id, p.name, p.price, p.status, c.name AS category, u.name AS seller
             FROM products p JOIN categories c ON c.category_id = p.category_id
             JOIN users u ON u.user_id = p.seller_id
             WHERE p.status <> 'removed' ORDER BY p.product_id DESC")->fetch_all(MYSQLI_ASSOC);
    }

    public function setStatus(int $id, string $status): bool
    {
        $result = $this->conn->execute_query("UPDATE products SET status = ? WHERE product_id = ? AND status = 'pending'", [$status, $id]);
        return $this->conn->affected_rows > 0;
    }
}
