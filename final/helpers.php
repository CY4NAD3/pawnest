<?php
// helpers.php - small functions used by every controller

// Week 13: details go to the log file, never to the page
error_reporting(E_ALL);
ini_set("display_errors", "0");
ini_set("log_errors", "1");

// Week 10 and 13: session cookie flags (set "secure" to true when the site uses HTTPS)
session_set_cookie_params([
    "httponly" => true,
    "samesite" => "Lax",
    "secure"   => false
]);
session_start();

// escape a value before printing it into HTML (Week 9)
function e($value) {
    return htmlspecialchars((string) $value);
}

// build a link to a page: url("shop") gives index.php?action=shop
function url($action, $params = []) {
    $link = "index.php?action=" . $action;
    foreach ($params as $key => $value) {
        $link .= "&" . $key . "=" . urlencode($value);
    }
    return $link;
}

// load a view file. The controller hands the data over in an array
function render($view, $data = []) {
    extract($data);
    require __DIR__ . "/views/" . $view . ".php";
}

// clean one text value: trim + stripslashes, and only strings (Week 9)
function clean($data) {
    if (!is_string($data)) {
        return "";
    }
    return stripslashes(trim($data));
}

// ---------- CSRF token (Week 13) ----------
function csrfToken() {
    if (empty($_SESSION["csrf"])) {
        $_SESSION["csrf"] = bin2hex(random_bytes(32));
    }
    return $_SESSION["csrf"];
}

// the token comes from a hidden form field or from the X-CSRF-Token header (AJAX)
function csrfOk() {
    $sent = $_POST["csrf"] ?? ($_SERVER["HTTP_X_CSRF_TOKEN"] ?? "");
    return hash_equals(csrfToken(), (string) $sent);
}

// ---------- who is logged in (Week 10) ----------
function currentUser() {
    if (!isset($_SESSION["user_id"])) {
        return null;
    }
    return [
        "id"   => $_SESSION["user_id"],
        "name" => $_SESSION["name"],
        "role" => $_SESSION["role"]
    ];
}

// each role lands on its own page after login
function roleHome($role) {
    $homes = ["customer" => "home", "seller" => "seller", "admin" => "admin", "rider" => "rider"];
    return $homes[$role] ?? "home";
}

function startSession($user) {
    session_regenerate_id(true);               // new session ID at login
    $_SESSION["user_id"] = (int) $user["user_id"];
    $_SESSION["name"]    = $user["name"];
    $_SESSION["role"]    = $user["role"];
}

// guard for a PAGE: not logged in -> login page, wrong role -> 403
function needRole($roles, $conn) {
    $user = currentUser();
    if ($user === null) {
        header("Location: " . url("login"));
        exit;
    }
    if (!stillActive($conn, $user["id"]) || !in_array($user["role"], $roles, true)) {
        http_response_code(403);
        echo "403 Forbidden: you may not open this page. <a href='index.php'>Home</a>";
        exit;
    }
    return $user;
}

// Guard an AJAX action. A background request should receive a status message, not a redirect.
function ajaxNeedRole($roles, $conn) {
    $user = currentUser();
    if ($user === null) {
        ajaxJsonOut(["error" => "Please log in"], 401);
    }
    if (!stillActive($conn, $user["id"]) || !in_array($user["role"], $roles, true)) {
        ajaxJsonOut(["error" => "Not allowed"], 403);
    }
    return $user;
}

// a blocked user loses access at once, even with an old session
function stillActive($conn, $id) {
    $result = $conn->execute_query("SELECT status FROM users WHERE user_id = ?", [$id]);
    $row = $result->fetch_assoc();
    if (!$row || $row["status"] !== "active") {
        session_unset();
        session_destroy();
        return false;
    }
    return true;
}

// ---------- cookies (Week 10) ----------
// a cookie is only for small, harmless settings: the user can read and change it,
// so never put a price, a role or a password in one
function saveCookie($name, $value, $days) {
    setcookie($name, $value, [
        "expires"  => time() + $days * 24 * 60 * 60,
        "path"     => "/",
        "httponly" => true,
        "samesite" => "Lax",
        "secure"   => false
    ]);
}

// read a cookie, but only when its value is in the allowed list
function readCookie($name, $allowed, $default) {
    $value = $_COOKIE[$name] ?? "";
    return in_array($value, $allowed, true) ? $value : $default;
}

// ---------- AJAX response helpers ----------
// JSON is used only as an optional way for AJAX to exchange small data values.
function ajaxJsonOut($data, $status = 200) {
    http_response_code($status);
    header("Content-Type: application/json; charset=UTF-8");
    echo json_encode($data);
    exit;
}

function jsonOut($data, $status = 200) {
    ajaxJsonOut($data, $status);
}

function ajaxJsonInput() {
    $data = json_decode(file_get_contents("php://input"), true);
    return is_array($data) ? $data : [];
}

// ---------- safe image upload (Week 9, Scenario 3) ----------
// returns [path, error]. No file chosen is not an error: path is ""
function saveImage($file) {
    if ($file === null || $file["error"] == UPLOAD_ERR_NO_FILE) {
        return ["", ""];
    }
    if ($file["error"] != UPLOAD_ERR_OK) {
        return ["", "The image could not be uploaded."];
    }
    $allowed = ["jpg" => "image/jpeg", "jpeg" => "image/jpeg", "png" => "image/png"];
    $ext = strtolower(pathinfo($file["name"], PATHINFO_EXTENSION));
    if (!isset($allowed[$ext])) {
        return ["", "Only JPG and PNG images are allowed."];
    }
    if ($file["size"] > 2 * 1024 * 1024) {
        return ["", "The image must be 2 MB or less."];
    }
    if (mime_content_type($file["tmp_name"]) != $allowed[$ext]) {
        return ["", "This file is not a real image."];
    }
    $newName = "uploads/" . time() . "_" . bin2hex(random_bytes(4)) . "." . $ext;
    move_uploaded_file($file["tmp_name"], __DIR__ . "/" . $newName);
    return [$newName, ""];
}
