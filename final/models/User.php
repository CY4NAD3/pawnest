<?php
// models/User.php - MODEL: accounts, passwords, reset tokens. It prints nothing.
class User
{
    private mysqli $conn;

    public function __construct(mysqli $conn)
    {
        $this->conn = $conn;
    }

    public function find(int $id): ?array
    {
        $result = $this->conn->execute_query("SELECT * FROM users WHERE user_id = ?", [$id]);
        return $result->fetch_assoc() ?: null;
    }

    public function findByEmail(string $email): ?array
    {
        $result = $this->conn->execute_query("SELECT * FROM users WHERE email = ?", [$email]);
        return $result->fetch_assoc() ?: null;
    }

    public function emailExists(string $email): bool
    {
        return $this->findByEmail($email) !== null;
    }

    // ---------- registration ----------
    // returns [ $clean, $errors ] like StudentModel::validate in the notes
    public function validateRegister(array $input): array
    {
        $clean = [
            "name"     => clean($input["name"] ?? ""),
            "email"    => strtolower(clean($input["email"] ?? "")),
            "phone"    => clean($input["phone"] ?? ""),
            "password" => is_string($input["password"] ?? "") ? ($input["password"] ?? "") : "",
            "confirm"  => is_string($input["confirmPassword"] ?? "") ? ($input["confirmPassword"] ?? "") : "",
            "gender"   => clean($input["gender"] ?? ""),
            "address"  => clean($input["address"] ?? ""),
            "role"     => clean($input["role"] ?? "customer")
        ];
        $errors = [];

        if ($clean["name"] === "") {
            $errors["name"] = "Name is required.";
        } elseif (!preg_match("/^[A-Za-z ]+$/", $clean["name"])) {
            $errors["name"] = "Only letters are allowed.";
        }

        if ($clean["email"] === "") {
            $errors["email"] = "Email is required.";
        } elseif (!filter_var($clean["email"], FILTER_VALIDATE_EMAIL)) {
            $errors["email"] = "Invalid email address.";
        } elseif ($this->emailExists($clean["email"])) {
            $errors["email"] = "This email is already registered.";
        }

        if ($clean["phone"] === "") {
            $errors["phone"] = "Mobile number is required.";
        } elseif (!preg_match("/^01[3-9][0-9]{8}$/", $clean["phone"])) {
            $errors["phone"] = "Use the format 01XXXXXXXXX (11 digits).";
        }

        $passwordError = $this->checkPassword($clean["password"]);
        if ($passwordError !== "") {
            $errors["password"] = $passwordError;
        }

        if ($clean["confirm"] === "") {
            $errors["confirmPassword"] = "Please confirm your password.";
        } elseif ($clean["confirm"] !== $clean["password"]) {
            $errors["confirmPassword"] = "Passwords do not match.";
        }

        if ($clean["gender"] === "") {
            $errors["gender"] = "Please select your gender.";
        } elseif (!in_array($clean["gender"], ["Male", "Female", "Other"], true)) {
            $errors["gender"] = "Invalid choice.";
        }

        if ($clean["address"] === "") {
            $errors["address"] = "Address is required.";
        } elseif (strlen($clean["address"]) < 10) {
            $errors["address"] = "Address must be at least 10 characters.";
        }

        // only customers and sellers can sign up. Riders and admins are made by the team
        if (!in_array($clean["role"], ["customer", "seller"], true)) {
            $errors["role"] = "Invalid account type.";
        }

        return [$clean, $errors];
    }

    // used for register and reset: 8 characters and at least one digit
    public function checkPassword(string $password): string
    {
        if ($password === "") {
            return "Password is required.";
        }
        if (strlen($password) < 8 || !preg_match("/[0-9]/", $password)) {
            return "Password must be at least 8 characters and have a digit.";
        }
        return "";
    }

    public function create(array $clean): int
    {
        $sql = "INSERT INTO users (name, email, password_hash, phone, gender, address, role)
                VALUES (?, ?, ?, ?, ?, ?, ?)";
        $result = $this->conn->execute_query($sql, [
            $clean["name"], $clean["email"], password_hash($clean["password"], PASSWORD_DEFAULT),
            $clean["phone"], $clean["gender"], $clean["address"], $clean["role"]
        ]);
        return (int) $this->conn->insert_id;
    }

    // ---------- password reset (token is stored hashed) ----------
    public function createResetToken(int $userId): string
    {
        $token = bin2hex(random_bytes(32));
        $result = $this->conn->execute_query("DELETE FROM password_resets WHERE user_id = ?", [$userId]);
        $result = $this->conn->execute_query(
            "INSERT INTO password_resets (user_id, token_hash, expires_at) VALUES (?, ?, ?)", [$userId, hash("sha256", $token), date("Y-m-d H:i:s", time() + 1800)]);
        return $token;
    }

    // returns the user id the token belongs to, or null when it is wrong or old
    public function userForToken(string $token): ?int
    {
        $result = $this->conn->execute_query(
            "SELECT user_id FROM password_resets WHERE token_hash = ? AND expires_at > NOW()", [hash("sha256", $token)]);
        $row = $result->fetch_assoc();
        return $row ? (int) $row["user_id"] : null;
    }

    public function setPassword(int $userId, string $password): void
    {
        $result = $this->conn->execute_query("UPDATE users SET password_hash = ? WHERE user_id = ?", [password_hash($password, PASSWORD_DEFAULT), $userId]);
        $result = $this->conn->execute_query("DELETE FROM password_resets WHERE user_id = ?", [$userId]);
    }

    // ---------- admin ----------
    public function all(): array
    {
        return $this->conn->query(
            "SELECT user_id, name, email, role, status FROM users ORDER BY user_id")->fetch_all(MYSQLI_ASSOC);
    }

    public function setStatus(int $id, string $status): bool
    {
        $result = $this->conn->execute_query("UPDATE users SET status = ? WHERE user_id = ? AND role <> 'admin'", [$status, $id]);
        return $this->conn->affected_rows > 0;
    }

    public function activeRiders(): array
    {
        return $this->conn->query(
            "SELECT user_id, name FROM users WHERE role = 'rider' AND status = 'active' ORDER BY name")->fetch_all(MYSQLI_ASSOC);
    }

    // ---------- rider profile ----------
    public function validateRiderProfile(array $input): array
    {
        $clean = [
            "name"  => clean($input["name"] ?? ""),
            "phone" => clean($input["phone"] ?? ""),
            "area"  => clean($input["area"] ?? ""),
            "vehicle" => clean($input["vehicle"] ?? "")
        ];
        $errors = [];
        if ($clean["name"] === "") {
            $errors["name"] = "Please fill in your name.";
        } elseif (!preg_match("/^[A-Za-z ]+$/", $clean["name"])) {
            $errors["name"] = "Only letters are allowed.";
        }
        if ($clean["phone"] === "") {
            $errors["phone"] = "Please fill in your phone.";
        } elseif (!preg_match("/^01[3-9][0-9]{8}$/", $clean["phone"])) {
            $errors["phone"] = "Use the format 01XXXXXXXXX (11 digits).";
        }
        if (!in_array($clean["area"], ["Mirpur", "Dhanmondi", "Uttara", "Banani", "Gulshan"], true)) {
            $errors["area"] = "Choose a delivery area.";
        }
        if (!in_array($clean["vehicle"], ["Bike", "Bicycle"], true)) {
            $errors["vehicle"] = "Choose a vehicle.";
        }
        return [$clean, $errors];
    }

    public function updateRiderProfile(int $id, array $clean): void
    {
        $result = $this->conn->execute_query(
            "UPDATE users SET name = ?, phone = ?, delivery_area = ?, vehicle = ? WHERE user_id = ?", [$clean["name"], $clean["phone"], $clean["area"], $clean["vehicle"], $id]);
    }
}
