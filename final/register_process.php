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
        $data = htmlspecialchars($data);
        return $data;
    }

if ($_SERVER["REQUEST_METHOD"] == "POST") 
{
    $name = test_input($_POST["name"]);
    $email = test_input($_POST["email"]);
    $password = $_POST["password"];
    $confirmPassword = $_POST["confirmPassword"];
    $gender = test_input($_POST["gender"] ?? "");
    $address = test_input($_POST["address"]);

    //Name validation
    if (empty($name)) {
        $errors[] = "Name is required.";
    }

    //Email validation
    if (empty($email)) 
    {
        $errors[] = "Email is required.";
    }
    elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) 
    {
        $errors[] = "Invalid email format.";
    }

    //Password validation
    if (empty($password)) 
    {
        $errors[] = "Password is required.";
    }

    if ($password != $confirmPassword) 
    {
        $errors[] = "Passwords do not match.";
    }

    //Gender validation
    if (empty($gender)) 
    {
        $errors[] = "Please select your gender.";
    }

    //Address validation
    if (empty($address)) 
    {
        $errors[] = "Address is required.";
    }

    if (count($errors) == 0) 
    {
        header(
            "Location: register_success.php?name=" .
            urlencode($name) .
            "&email=" .
            urlencode($email) .
            "&gender=" .
            urlencode($gender) .
            "&address=" .
            urlencode($address)
        );
        exit();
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
        foreach ($errors as $error) 
        {
            echo $error . "<br>";
        }
        echo '<br><a href="register.php">Go Back</a>';
    }
    ?>
</body>
</html>