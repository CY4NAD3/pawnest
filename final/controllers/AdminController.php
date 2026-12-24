<?php
// controllers/AdminController.php - CONTROLLER: the admin dashboard.
require_once __DIR__ . "/../models/User.php";
require_once __DIR__ . "/../models/Product.php";
require_once __DIR__ . "/../models/Category.php";
require_once __DIR__ . "/../models/Order.php";

class AdminController
{
    private mysqli $conn;
    private User $users;
    private Product $products;
    private Category $categories;
    private Order $orders;
    private const IDLE_SECONDS = 900;     // 15 minutes without a request = logged out
    private const TABS = ["dashboard", "listings", "users", "categories", "orders", "riders"];

    public function __construct(mysqli $conn)
    {
        $this->conn        = $conn;
        $this->users      = new User($conn);
        $this->products   = new Product($conn);
        $this->categories = new Category($conn);
        $this->orders     = new Order($conn);
    }

    public function dashboard(): void
    {
        needRole(["admin"], $this->conn);
        if ($this->idleTooLong()) {
            header("Location: " . url("login"));
            exit;
        }
        render("admin/dashboard", [
            "tab" => readCookie("pn_admin_tab", self::TABS, "dashboard"),   // COOKIE written by admin.js
            "lastVisit" => $this->lastVisit()
        ]);
    }

    // guard for every admin API call: right role, and not idle for too long
    private function apiGuard(): void
    {
        apiNeedRole(["admin"], $this->conn);
        if ($this->idleTooLong()) {
            jsonOut(["error" => "Your session has expired. Please log in again."], 401);
        }
    }

    // SESSION: remember the time of the last request. Too old -> the session is destroyed
    private function idleTooLong(): bool
    {
        $last = $_SESSION["admin_last_active"] ?? time();
        if (time() - $last > self::IDLE_SECONDS) {
            session_unset();
            session_destroy();
            return true;
        }
        $_SESSION["admin_last_active"] = time();
        return false;
    }

    // COOKIE + SESSION: the cookie keeps the time of this visit for the next login.
    // The session keeps the old time, so a page reload does not change what is shown
    private function lastVisit(): string
    {
        if (!isset($_SESSION["admin_last_visit"])) {
            $old = $_COOKIE["pn_admin_visit"] ?? "";
            $valid = is_string($old) && preg_match("/^[0-9]{10}$/", $old);
            $_SESSION["admin_last_visit"] = $valid ? date("d M Y, h:i A", (int) $old) : "First visit";
            saveCookie("pn_admin_visit", (string) time(), 30);
        }
        return $_SESSION["admin_last_visit"];
    }

    // ---------- JSON API ----------
    // everything the dashboard shows, in one answer
    public function apiData(): void
    {
        $this->apiGuard();
        $users = $this->users->all();
        $listings = $this->products->allForAdmin();
        $orders = $this->orders->all();

        $pending = 0;
        foreach ($listings as $l) {
            if ($l["status"] === "pending") {
                $pending++;
            }
        }
        jsonOut([
            "stats" => [
                "users" => count($users), "pending" => $pending,
                "orders" => count($orders), "revenue" => $this->orders->revenue()
            ],
            "users" => $users,
            "listings" => $listings,
            "orders" => $orders,
            "categories" => $this->categories->all(),
            "riders" => $this->users->activeRiders()
        ]);
    }

    // approve or reject a pending listing
    public function apiListing(): void
    {
        $this->apiGuard();
        $data = jsonInput();
        $status = $data["status"] ?? "";
        if (!in_array($status, ["approved", "rejected"], true)) {
            jsonOut(["error" => "Invalid status"], 400);
        }
        if (!$this->products->setStatus((int) ($data["id"] ?? 0), $status)) {
            jsonOut(["error" => "Only a pending listing can be changed"], 404);
        }
        jsonOut(["status" => $status]);
    }

    public function apiUser(): void
    {
        $this->apiGuard();
        $data = jsonInput();
        $status = $data["status"] ?? "";
        if (!in_array($status, ["active", "blocked"], true)) {
            jsonOut(["error" => "Invalid status"], 400);
        }
        if (!$this->users->setStatus((int) ($data["id"] ?? 0), $status)) {
            jsonOut(["error" => "User not found (an admin cannot be blocked)"], 404);
        }
        jsonOut(["status" => $status]);
    }

    public function apiCategoryAdd(): void
    {
        $this->apiGuard();
        $data = jsonInput();
        $problem = $this->categories->add((string) ($data["name"] ?? ""), (string) ($data["type"] ?? ""));
        if ($problem !== "") {
            jsonOut(["error" => $problem], 400);
        }
        jsonOut(["added" => true], 201);
    }

    public function apiCategoryRemove(): void
    {
        $this->apiGuard();
        $data = jsonInput();
        $problem = $this->categories->remove((int) ($data["id"] ?? 0));
        if ($problem !== "") {
            jsonOut(["error" => $problem], 400);
        }
        jsonOut(["removed" => true]);
    }

    public function apiOrderStatus(): void
    {
        $this->apiGuard();
        $data = jsonInput();
        if (!$this->orders->setStatus((int) ($data["id"] ?? 0), (string) ($data["status"] ?? ""))) {
            jsonOut(["error" => "Order not found or invalid status"], 400);
        }
        jsonOut(["status" => $data["status"]]);
    }

    public function apiAssignRider(): void
    {
        $this->apiGuard();
        $data = jsonInput();
        if (!$this->orders->assignRider((int) ($data["order_id"] ?? 0), (int) ($data["rider_id"] ?? 0))) {
            jsonOut(["error" => "Could not assign this rider"], 400);
        }
        jsonOut(["assigned" => true]);
    }
}
