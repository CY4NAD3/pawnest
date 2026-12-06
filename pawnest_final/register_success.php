<?php
$name = $_GET["name"] ?? "";
$email = $_GET["email"] ?? "";
$gender = $_GET["gender"] ?? "";
$address = $_GET["address"] ?? "";
?>

<!DOCTYPE html>
<html>
<head>
    <title>Registration Successful</title>
</head>
<body>
    <h2>Registration Successful!</h2>

    <p>Name: <?php echo htmlspecialchars($name); ?></p>
    <p>Email: <?php echo htmlspecialchars($email); ?></p>
    <p>Gender: <?php echo htmlspecialchars($gender); ?></p>
    <p>Address: <?php echo htmlspecialchars($address); ?></p>
    <a href="login.php">Go to Login</a>
</body>
</html>