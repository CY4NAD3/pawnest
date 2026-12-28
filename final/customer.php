<?php
// login_process.php sends a customer here: the home page when it is merged, or else the cart
$hasHome = is_file(__DIR__ . "/controllers/ShopController.php");
header("Location: index.php?action=" . ($hasHome ? "home" : "cart"));
exit;
