<?php
require_once __DIR__ . "/config.php";
$errors = [];
$message = "";
$email = "";
$newPassword = "";
$confirmPassword = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST["email"] ?? "");
    $newPassword = $_POST["newPassword"] ?? "";
    $confirmPassword = $_POST["confirmPassword"] ?? "";

    //Validate email
    if (empty($email)) {
        $errors["email"] = "Email is required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors["email"] = "Enter a valid email address.";
    }

    //Validate new password
    if (empty($newPassword)) {
        $errors["newPassword"] = "New password is required.";
    } elseif (strlen($newPassword) < 8) {
        $errors["newPassword"] = "Password must be at least 8 characters.";
    }

    //Validate confirm password
    if (empty($confirmPassword)) {
        $errors["confirmPassword"] = "Please confirm your password.";
    } elseif ($newPassword !== $confirmPassword) {
        $errors["confirmPassword"] = "Passwords do not match.";
    }

    //if validation is successful,update password 
    if (empty($errors)) {

        $stmt = mysqli_prepare(
            $conn,
            "SELECT user_id FROM users WHERE email = ? LIMIT 1"
        );

        mysqli_stmt_bind_param($stmt, "s", $email);
        mysqli_stmt_execute($stmt);

        $result = mysqli_stmt_get_result($stmt);
        $user = mysqli_fetch_assoc($result);

        if ($user) {

            $passwordHash = password_hash($newPassword, PASSWORD_DEFAULT);

            $update = mysqli_prepare(
                $conn,
                "UPDATE users SET password_hash = ? WHERE user_id = ?"
            );

            mysqli_stmt_bind_param(
                $update,
                "si",
                $passwordHash,
                $user["user_id"]
            );

            if (mysqli_stmt_execute($update)) {
                $message = "Password reset successfully! You can now log in.";
                $email = "";
            } else {
                $message = "Unable to reset password. Please try again.";
            }

            mysqli_stmt_close($update);

        } 
        else {
            $errors["email"] = "This email address is not registered.";
        }

        mysqli_stmt_close($stmt);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PawNest - Forgot Password</title>
    <link rel="stylesheet" href="css/login_register.css">
</head>

<body class="container">
    <div class="welcomeSection">

        <div class="logo">
            <img src="../mid/PawNest_Assets/logo/logo-horizontal-white.png"
                 alt="PawNest Logo">
        </div>

        <div class="heroDog">
            <img src="../mid/PawNest_Assets/mascots/hero-dog-and-cat.png"
                 alt="Dog and Cat">
        </div>

        <div class="welcomeText">
            <h1>Welcome to the family</h1>
            <p>Pets, supplies and friendly sellers in one place.</p>
        </div>
    </div>

    <div class="loginSection">

        <div class="loginCard">

            <h1>Reset Password</h1>

            <p class="subtitle">
                Enter your registered email and new password below.
            </p>

            <?php if (!empty($message)): ?>
                <p class="success"><?php echo htmlspecialchars($message); ?></p>
            <?php endif; ?>

            <form id="forgotPasswordForm" method="POST"
                  action="" novalidate>

                <!-- Email -->
                <div class="form-group">

                    <label for="email">Email Address</label>

                    <input type="email"
                           id="email"
                           name="email"
                           placeholder="Enter your registered email"
                           value="<?php echo htmlspecialchars($email); ?>">

                    <span class="error" id="emailError">
                        <?php echo htmlspecialchars($errors["email"] ?? ""); ?>
                    </span>

                </div>

                <!-- New Password -->
                <div class="form-group">

                    <label for="newPassword">New Password</label>

                    <input type="password"
                           id="newPassword"
                           name="newPassword"
                           placeholder="Enter new password">

                    <span class="error" id="newPasswordError">
                        <?php echo htmlspecialchars($errors["newPassword"] ?? ""); ?>
                    </span>

                </div>

                <!-- Confirm Password -->
                <div class="form-group">

                    <label for="confirmPassword">Confirm Password</label>

                    <input type="password"
                           id="confirmPassword"
                           name="confirmPassword"
                           placeholder="Confirm new password">

                    <span class="error" id="confirmPasswordError">
                        <?php echo htmlspecialchars($errors["confirmPassword"] ?? ""); ?>
                    </span>

                </div>

                <!-- Show Password -->
                <div class="options">

                    <label>
                        <input type="checkbox" id="showPassword">
                        Show password
                    </label>

                </div>

                <!-- Reset Password Button -->
                <button type="submit" class="btn">
                    Reset Password
                </button>

                <div class="register-section">

                    <p>
                        Remember your password?
                        <a href="Login.html">Log in</a>
                    </p>
                </div>
            </form>
        </div>
    </div>

    <script src="js/forgotPassword.js"></script>

</body>
</html>