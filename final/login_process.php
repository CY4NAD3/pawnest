<?php
$errors = [];

function test_input(mixed $data): string 
{
    if (!is_string($data)) 
    {
        return "";
    }
    $data = trim($data);
    $data = stripslashes($data);
    return $data;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $role = test_input($_POST["role"] ?? "");
    $email = test_input($_POST["email"] ?? "");
    $password = test_input($_POST["password"] ?? "");

   //Role validation
    if (empty($role)) 
    {
        $errors[] = "Please select your role.";
    } 
    elseif (!in_array($role, ["customer", "seller", "admin", "rider"], true)) 
    {
        $errors[] = "Invalid role selected.";
    }

    //Email validation
    if (empty($email)) 
    {
        $errors[] = "Email is required.";
    } 
    elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) 
    {
        $errors[] = "Invalid email address.";
    }

    //Password validation
    if (empty($password)) 
    {
        $errors[] = "Password is required.";
    }

    if (count($errors) == 0) 
    {
        if ($role == "customer") 
        {
            header("Location: customer.php");
            exit();
        } 
       elseif ($role == "seller") 
        {
            header("Location: sellerDashboard.php");
            exit();
        } 
        elseif ($role == "admin") 
        {
            header("Location: admin.php");
            exit();
        } 
        elseif ($role == "rider") 
        {
            header("Location: rider.php");
            exit();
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

if (count($errors) > 0) 
{

    echo "<h3>Login Failed</h3>";

    foreach ($errors as $error) 
    {
        echo "<p>" . htmlspecialchars($error) . "</p>";
    }

    echo '<a href="login.php">Go Back</a>';

} 
else 
{
    echo "<p>Login successful.</p>";
}

?>
</body>
</html>