<?php
session_start();
//Check login session
if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit();
}

$name = $_SESSION["name"];
$email = $_SESSION["email"];
$role = $_SESSION["role"];

//Select dashboard according to role
if ($role === "customer") {
    $dashboard = "customer.php";
}
elseif ($role === "seller") {
    $dashboard = "sellerDashboard.php";
}
elseif ($role === "admin") {
    $dashboard = "admin.php";
}
elseif ($role === "rider") {
    $dashboard = "rider.php";
}
else {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login Successful</title>
</head>
<body>
    <h2>Login Successful!</h2>
    <p>
        <strong>Name:</strong>
        <?php echo htmlspecialchars($name); ?>
    </p>

    <p>
        <strong>Email:</strong>
        <?php echo htmlspecialchars($email); ?>
    </p>

    <p>
        <strong>Role:</strong>
        <?php echo htmlspecialchars($role); ?>
    </p>

    <a href="<?php echo htmlspecialchars($dashboard); ?>">
        <button type="button">Go to Dashboard</button>
    </a>
    <br><br>

    <a href="login.php">Back to Login</a>
</body>
</html>