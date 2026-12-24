<?php
require_once __DIR__ . "/helpers.php";
require_once __DIR__ . "/db.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: login.php");
    exit();
}
//Get form data
$role = trim($_POST["role"] ?? "");
$email = trim($_POST["email"] ?? "");
$password = $_POST["password"] ?? "";

//Role validation
if (!in_array($role, ["customer", "seller", "admin", "rider"], true)) {
    $_SESSION["login_error"] = "Please select a valid role.";
    header("Location: login.php");
    exit();
}

//Email validation
if ($email === "" || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $_SESSION["login_error"] = "Please enter a valid email address.";
    header("Location: login.php");
    exit();
}

//Password validation
if (!is_string($password) || $password === "") {
    $_SESSION["login_error"] = "Password is required.";
    header("Location: login.php");
    exit();
}

//Find user in database
$sql = "SELECT user_id, name, email, password_hash, role, status
        FROM users
        WHERE email = ? AND role = ?
        LIMIT 1";

$stmt = mysqli_prepare($conn, $sql);

if (!$stmt) {
    $_SESSION["login_error"] = "Something went wrong. Please try again.";
    header("Location: login.php");
    exit();
}

mysqli_stmt_bind_param($stmt, "ss", $email, $role);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
if (!$result) {
    mysqli_stmt_close($stmt);
    $_SESSION["login_error"] = "Unable to retrieve user information.";
    header("Location: login.php");
    exit();
}
$user = mysqli_fetch_assoc($result);

mysqli_stmt_close($stmt);

//Verify email and password
if (!$user || !password_verify($password, $user["password_hash"])) {
    $_SESSION["login_error"] = "Incorrect email, password, or selected role.";
    header("Location: login.php");
    exit();
}

//Check account status
if ($user["status"] !== "active") {
    $_SESSION["login_error"] = "Your account is blocked. Please contact the administrator.";
    header("Location: login.php");
    exit();
}

//Regenerate session ID
session_regenerate_id(true);

//Store user information
$_SESSION["user_id"] = $user["user_id"];
$_SESSION["name"] = $user["name"];
$_SESSION["email"] = $user["email"];
$_SESSION["role"] = $user["role"];

mysqli_close($conn);

//Redirect according to role
if ($role === "customer") {
    header("Location: customer.php");
    exit();
}
elseif ($role === "seller") {
    header("Location: sellerDashboard.php");
    exit();
}
elseif ($role === "admin") {
    header("Location: admin.php");
    exit();
}
elseif ($role === "rider") {
    header("Location: index.php?action=rider");
    exit();
}
?>