<?php
// index.php - FRONT CONTROLLER for the pages (Week 8 and 9 MVC pattern).
// Every page request comes here. The table below lists the ONLY allowed actions.
// Reading actions use GET, changing actions use POST.
require_once __DIR__ . "/db.php";
require_once __DIR__ . "/helpers.php";
foreach (["ShopController", "AuthController", "CartController", "SellerController", "AdminController", "RiderController"] as $name) {
    // a teammate's controller that is not merged yet is skipped: its pages answer 404
    if (is_file(__DIR__ . "/controllers/" . $name . ".php")) {
        require_once __DIR__ . "/controllers/" . $name . ".php";
    }
}

$routes = [
    "GET" => [
        "home"            => ["ShopController", "home"],
        "shop"            => ["ShopController", "shop"],
        "dogs"            => ["ShopController", "dogs"],
        "cats"            => ["ShopController", "cats"],
        "supplies"        => ["ShopController", "supplies"],
        "login"           => ["AuthController", "loginForm"],
        "register"        => ["AuthController", "registerForm"],
        "forgot"          => ["AuthController", "forgotForm"],
        "reset"           => ["AuthController", "resetForm"],
        "cart"            => ["CartController", "cart"],
        "checkout"        => ["CartController", "checkoutForm"],
        "orders"          => ["CartController", "orders"],
        "seller"          => ["SellerController", "dashboard"],
        "admin"           => ["AdminController", "dashboard"],
        "rider"           => ["RiderController", "deliveries"],
        "rider-delivered" => ["RiderController", "delivered"],
        "rider-profile"   => ["RiderController", "profile"]
    ],
    "POST" => [
        "login"    => ["AuthController", "login"],
        "register" => ["AuthController", "register"],
        "forgot"   => ["AuthController", "forgot"],
        "reset"    => ["AuthController", "reset"],
        "logout"   => ["AuthController", "logout"],
        "checkout" => ["CartController", "checkout"]
    ]
];

$method = $_SERVER["REQUEST_METHOD"];
$action = $_GET["action"] ?? "home";

// login.php is the team's login page. Used while there is no AuthController
if (!class_exists("AuthController") && ($action === "login" || $action === "logout")) {
    if ($action === "logout" && $method === "POST" && csrfOk()) {
        session_unset();
        session_destroy();
    }
    header("Location: login.php");
    exit;
}

if (is_string($action) && isset($routes[$method][$action]) && class_exists($routes[$method][$action][0])) {
    $controller = new $routes[$method][$action][0]($conn);
    $controller->{$routes[$method][$action][1]}();
} else {
    http_response_code(404);
    echo "404 Page not found. <a href='index.php'>Home</a>";
}
