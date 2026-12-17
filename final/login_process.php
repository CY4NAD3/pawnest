<?php
require_once __DIR__ . "/config.php";
session_start();

$errors = [];

function test_input(mixed $data): string
{
    if (!is_string($data)) {
        return "";
    }
    return trim(stripslashes($data));
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $role = test_input($_POST["role"] ?? "");
    $email = test_input($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";

    //Role validation
    if (empty($role)) {
        $errors[] = "Please select your role.";
    } elseif (!in_array($role, ["customer", "seller", "admin", "rider"], true)) {
        $errors[] = "Invalid role selected.";
    }

    //Email validation
    if (empty($email)) {
        $errors[] = "Email is required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Invalid email address.";
    }

    //Password validation
    if (!is_string($password) || $password === "") {
        $errors[] = "Password is required.";
    }

    //Database login verification
    if (count($errors) == 0) {

        $sql = "SELECT user_id, name, email, password_hash, role
                FROM users
                WHERE email = ? AND role = ?
                LIMIT 1";

        $stmt = mysqli_prepare($conn, $sql);

        if ($stmt) {

            mysqli_stmt_bind_param($stmt, "ss", $email, $role);

            mysqli_stmt_execute($stmt);

            $result = mysqli_stmt_get_result($stmt);

            if ($user = mysqli_fetch_assoc($result)) {

                if (password_verify($password, $user["password_hash"])) {

                    // Store user information in session
                    $_SESSION["user_id"] = $user["user_id"];
                    $_SESSION["name"] = $user["name"];
                    $_SESSION["email"] = $user["email"];
                    $_SESSION["role"] = $user["role"];

                    mysqli_stmt_close($stmt);
                    mysqli_close($conn);

                    if ($role == "customer") {
                        header("Location: customer.php");
                        exit();
                    }
                    elseif ($role == "seller") {
                        header("Location: sellerDashboard.php");
                        exit();
                    }
                    elseif ($role == "admin") {
                        header("Location: admin.php");
                        exit();
                    }
                    elseif ($role == "rider") {
                        header("Location: rider.php");
                        exit();
                    }

                } else {
                    $errors[] = "Incorrect email or password.";
                }

            } else {
                $errors[] = "Incorrect email or password.";
            }

            mysqli_stmt_close($stmt);

        } else {
            $errors[] = "Database query failed.";
        }
    }
}

?>

<!DOCTYPE html>
<html>
<head>
    <title>Login Result</title>
</head>

<body>

<h2>Login Result</h2>

<?php

if (count($errors) > 0) {

    echo "<h3>Login Failed</h3>";

    foreach ($errors as $error) {
        echo "<p>" . htmlspecialchars($error) . "</p>";
    }

    echo '<a href="Login.php">Go Back</a>';

} else {
    echo "<p>Login successful.</p>";
}

?>
</body>
</html>