<?php
// api.php - the JSON API (Week 12 and 13). It prints data only, never HTML.
// Status codes: 200 OK, 201 Created, 400 Bad Request, 401 not logged in,
// 403 Forbidden, 404 Not Found, 405 Method Not Allowed, 500 server error.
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
        "products"        => ["ShopController", "apiProducts"],
        "featured"        => ["ShopController", "apiFeatured"],
        "email-exists"    => ["AuthController", "apiEmailExists"],
        "cart"            => ["CartController", "apiCart"],
        "cart-count"      => ["CartController", "apiCartCount"],
        "seller-listings" => ["SellerController", "apiListings"],
        "seller-orders"   => ["SellerController", "apiOrders"],
        "admin-data"      => ["AdminController", "apiData"],
        "rider-deliveries" => ["RiderController", "apiDeliveries"]
    ],
    "POST" => [
        "cart-add"            => ["CartController", "apiAdd"],
        "cart-update"         => ["CartController", "apiUpdate"],
        "cart-remove"         => ["CartController", "apiRemove"],
        "checkout"            => ["CartController", "apiCheckout"],
        "seller-save"         => ["SellerController", "apiSave"],
        "seller-delete"       => ["SellerController", "apiDelete"],
        "seller-order-ready"  => ["SellerController", "apiOrderReady"],
        "admin-listing"       => ["AdminController", "apiListing"],
        "admin-user"          => ["AdminController", "apiUser"],
        "admin-category-add"  => ["AdminController", "apiCategoryAdd"],
        "admin-category-remove" => ["AdminController", "apiCategoryRemove"],
        "admin-order-status"  => ["AdminController", "apiOrderStatus"],
        "admin-assign-rider"  => ["AdminController", "apiAssignRider"],
        "rider-next"          => ["RiderController", "apiNext"],
        "rider-profile-save"  => ["RiderController", "apiProfileSave"]
    ]
];

$method = $_SERVER["REQUEST_METHOD"];
$action = $_GET["action"] ?? "";

if (!is_string($action) || (!isset($routes["GET"][$action]) && !isset($routes["POST"][$action]))) {
    jsonOut(["error" => "No such endpoint"], 404);
}
if (isset($routes[$method][$action]) && !class_exists($routes[$method][$action][0])) {
    jsonOut(["error" => "This part is not merged yet"], 404);
}
if (!isset($routes[$method][$action])) {
    jsonOut(["error" => "Method not allowed"], 405);
}
// every POST must carry the CSRF token (Week 13)
if ($method === "POST" && !csrfOk()) {
    jsonOut(["error" => "Bad security token. Reload the page."], 403);
}

try {
    $controller = new $routes[$method][$action][0]($conn);
    $controller->{$routes[$method][$action][1]}();
} catch (mysqli_sql_exception $e) {
    error_log($e->getMessage());                      // details only in the log
    jsonOut(["error" => "Something went wrong"], 500);
}
