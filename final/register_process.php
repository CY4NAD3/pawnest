<?php
session_start();
require_once __DIR__ . "/config.php";
$errors = [];

function test_input(mixed $data): string
{
    if (!is_string($data)) {
        return "";
    }
    $data = trim($data);
    $data = stripslashes($data);
    return $data;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = test_input($_POST["name"] ?? "");
    $email = test_input($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";
    $confirmPassword = $_POST["confirmPassword"] ?? "";
    $gender = test_input($_POST["gender"] ?? "");
    $address = test_input($_POST["address"] ?? "");
    $role = test_input($_POST["role"] ?? "");

    //Name validation
    if (empty($name)) {
        $errors[] = "Name is required.";
    }
    elseif (strlen($name) > 100) {
        $errors[] = "Name cannot exceed 100 characters.";
    }

    //Email validation
    if (empty($email)) {
        $errors[] = "Email is required.";
    }
    elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Invalid email format.";
    }
    elseif (strlen($email) > 100) {
        $errors[] = "Email cannot exceed 100 characters.";
    }

    //Password validation
    if (empty($password)) {
        $errors[] = "Password is required.";
    }
    elseif (!is_string($password) || strlen($password) < 6) {
        $errors[] = "Password must be at least 6 characters.";
    }

    //Confirm password validation
    if (empty($confirmPassword)) {
        $errors[] = "Please confirm your password.";
    }
    elseif ($password !== $confirmPassword) {
        $errors[] = "Passwords do not match.";
    }

    //Role validation
    if (empty($role)) {
        $errors[] = "Please select your role.";
    }
    elseif (!in_array($role, ["customer", "seller", "rider"], true)) {
        $errors[] = "Invalid role selected.";
    }

    //Gender validation
    if (empty($gender)) {
        $errors[] = "Please select your gender.";
    }
    elseif (!in_array($gender, ["Male", "Female", "Other"], true)) {
        $errors[] = "Invalid gender selected.";
    }

    //Address validation
    if (empty($address)) {
        $errors[] = "Address is required.";
    }
    elseif (strlen($address) < 10) {
        $errors[] = "Address must be at least 10 characters.";
    }
    elseif (strlen($address) > 255) {
        $errors[] = "Address cannot exceed 255 characters.";
    }

    //Database operations
    if (count($errors) == 0)
    {
        //Check duplicate email
        $check_sql = "SELECT email FROM users WHERE email = ?";
        $check_stmt = mysqli_prepare($conn, $check_sql);

        if (!$check_stmt) {
            die("Database query error: " . mysqli_error($conn));
        }

        mysqli_stmt_bind_param($check_stmt, "s", $email);
        mysqli_stmt_execute($check_stmt);
        mysqli_stmt_store_result($check_stmt);

        if (mysqli_stmt_num_rows($check_stmt) > 0) {
            $errors[] = "This email is already registered.";
        }

        mysqli_stmt_close($check_stmt);

        //Insert new user
        if (count($errors) == 0)
        {
            $password_hash = password_hash($password, PASSWORD_DEFAULT);

            $sql = "INSERT INTO users
                    (name, email, password_hash, gender, address, role)
                    VALUES (?, ?, ?, ?, ?, ?)";

            $stmt = mysqli_prepare($conn, $sql);

            if (!$stmt) {
                die("Database query error: " . mysqli_error($conn));
            }

            mysqli_stmt_bind_param(
                $stmt,
                "ssssss",
                $name,
                $email,
                $password_hash,
                $gender,
                $address,
                $role
            );

            if (mysqli_stmt_execute($stmt)) {
                mysqli_stmt_close($stmt);

                $_SESSION["registered_name"] = $name;

                header("Location: register_success.php");
                exit();
            }
            else {
                $errors[] = "Registration failed. Please try again.";
            }

            mysqli_stmt_close($stmt);
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Registration Result</title>
</head>
<body>

    <h2>Registration Result</h2>

    <?php
    if (count($errors) > 0)
    {
        foreach ($errors as $error) {
            echo htmlspecialchars($error) . "<br>";
        }
        echo '<br><a href="register.php">Go Back</a>';
    }
    ?>
</body>
</html>