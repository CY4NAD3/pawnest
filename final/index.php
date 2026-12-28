<?php
// index.php - FRONT CONTROLLER for the pages and their AJAX actions.
// Reading actions use GET. Actions that change data use POST.
require_once __DIR__ . "/db.php";
require_once __DIR__ . "/helpers.php";

foreach (["ShopController", "AuthController", "CartController", "SellerController", "AdminController", "RiderController"] as $name) {
    // A teammate's controller that is not merged yet is skipped.
    if (is_file(__DIR__ . "/controllers/" . $name . ".php")) {
        require_once __DIR__ . "/controllers/" . $name . ".php";
    }
}

$routes = [
    "GET" => [
        "home"             => ["ShopController", "home"],
        "shop"             => ["ShopController", "shop"],
        "dogs"             => ["ShopController", "dogs"],
        "cats"             => ["ShopController", "cats"],
        "supplies"         => ["ShopController", "supplies"],
        "login"            => ["AuthController", "loginForm"],
        "register"         => ["AuthController", "registerForm"],
        "forgot"           => ["AuthController", "forgotForm"],
        "reset"            => ["AuthController", "resetForm"],
        "cart"             => ["CartController", "cart"],
        "checkout"         => ["CartController", "checkoutForm"],
        "orders"           => ["CartController", "orders"],
        "seller"           => ["SellerController", "dashboard"],
        "admin"            => ["AdminController", "dashboard"],
        "rider"            => ["RiderController", "deliveries"],
        "rider-delivered"  => ["RiderController", "delivered"],
        "rider-profile"    => ["RiderController", "profile"],
        "ajax-shop-products" => ["ShopController", "ajaxProducts"],
        "ajax-cart"        => ["CartController", "ajaxCart"],
        "ajax-cart-count"  => ["CartController", "ajaxCartCount"],
        "ajax-admin-data"  => ["AdminController", "ajaxData"]
    ],
    "POST" => [
        "login"              => ["AuthController", "login"],
        "register"           => ["AuthController", "register"],
        "forgot"             => ["AuthController", "forgot"],
        "reset"              => ["AuthController", "reset"],
        "logout"             => ["AuthController", "logout"],
        "checkout"           => ["CartController", "checkout"],
        "ajax-cart-add"      => ["CartController", "ajaxAdd"],
        "ajax-cart-update"   => ["CartController", "ajaxUpdate"],
        "ajax-cart-remove"   => ["CartController", "ajaxRemove"],
        "ajax-checkout"      => ["CartController", "ajaxCheckout"],
        "ajax-admin-listing" => ["AdminController", "ajaxListing"],
        "ajax-admin-user"    => ["AdminController", "ajaxUser"],
        "ajax-admin-category-add" => ["AdminController", "ajaxCategoryAdd"],
        "ajax-admin-category-remove" => ["AdminController", "ajaxCategoryRemove"],
        "ajax-admin-order-status" => ["AdminController", "ajaxOrderStatus"],
        "ajax-admin-assign-rider" => ["AdminController", "ajaxAssignRider"],
        "ajax-rider-next"    => ["RiderController", "ajaxNext"],
        "ajax-rider-profile-save" => ["RiderController", "ajaxProfileSave"]
    ]
];

$method = $_SERVER["REQUEST_METHOD"];
$action = $_GET["action"] ?? "home";

// The login page is still the group's existing standalone page.
if (!class_exists("AuthController") && ($action === "login" || $action === "logout")) {
    if ($action === "logout" && $method === "POST" && csrfOk()) {
        session_unset();
        session_destroy();
    }
    header("Location: login.php");
    exit;
}

if (!is_string($action) || !isset($routes[$method][$action])) {
    http_response_code(404);
    echo "404 Page not found. <a href='index.php'>Home</a>";
    exit;
}

$route = $routes[$method][$action];
if (!class_exists($route[0])) {
    http_response_code(404);
    echo "This page is not available yet. <a href='index.php'>Home</a>";
    exit;
}

// Every AJAX action that changes data must carry the session's CSRF token.
if ($method === "POST" && substr($action, 0, 5) === "ajax-" && !csrfOk()) {
    ajaxJsonOut(["error" => "Bad security token. Reload the page."], 403);
}

try {
    $controller = new $route[0]($conn);
    $controller->{$route[1]}();
} catch (mysqli_sql_exception $e) {
    error_log($e->getMessage());
    if (substr($action, 0, 5) === "ajax-") {
        ajaxJsonOut(["error" => "Something went wrong. Please try again."], 500);
    }
    http_response_code(500);
    echo "Something went wrong. Please try again.";
}
