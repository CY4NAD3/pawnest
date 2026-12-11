<?php
$role = $_GET["role"] ?? "";
$email = $_GET["email"] ?? "";

$request_role = $_REQUEST["role"] ?? "";
$request_email = $_REQUEST["email"] ?? "";
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login Successful</title>
</head>
<body>
<h2>Login Successful</h2>

<p>
    <strong>Role:</strong>
    <?php echo htmlspecialchars($role); ?>
</p>

<p>
    <strong>Email:</strong>
    <?php echo htmlspecialchars($email); ?>
</p>

<p>
    <strong>Request Role:</strong>
    <?php echo htmlspecialchars($request_role); ?>
</p>

<p>
    <strong>Request Email:</strong>
    <?php echo htmlspecialchars($request_email); ?>
</p>

<a href="login.php">Back to Login</a>
</body>
</html>