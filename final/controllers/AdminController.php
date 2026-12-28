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

    // guard for every admin AJAX action: right role, and not idle for too long
    private function ajaxGuard(): void
    {
        ajaxNeedRole(["admin"], $this->conn);
        if ($this->idleTooLong()) {
            ajaxJsonOut(["error" => "Your session has expired. Please log in again."], 401);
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

    // ---------- AJAX actions ----------
    // everything the dashboard shows, in one answer
    public function ajaxData(): void
    {
        $this->ajaxGuard();
        $users = $this->users->all();
        $listings = $this->products->allForAdmin();
        $orders = $this->orders->all();

        $pending = 0;
        foreach ($listings as $l) {
            if ($l["status"] === "pending") {
                $pending++;
            }
        }
        ajaxJsonOut([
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
    public function ajaxListing(): void
    {
        $this->ajaxGuard();
        $data = ajaxJsonInput();
        $status = $data["status"] ?? "";
        if (!in_array($status, ["approved", "rejected"], true)) {
            ajaxJsonOut(["error" => "Invalid status"], 400);
        }
        if (!$this->products->setStatus((int) ($data["id"] ?? 0), $status)) {
            ajaxJsonOut(["error" => "Only a pending listing can be changed"], 404);
        }
        ajaxJsonOut(["status" => $status]);
    }

    public function ajaxUser(): void
    {
        $this->ajaxGuard();
        $data = ajaxJsonInput();
        $status = $data["status"] ?? "";
        if (!in_array($status, ["active", "blocked"], true)) {
            ajaxJsonOut(["error" => "Invalid status"], 400);
        }
        if (!$this->users->setStatus((int) ($data["id"] ?? 0), $status)) {
            ajaxJsonOut(["error" => "User not found (an admin cannot be blocked)"], 404);
        }
        ajaxJsonOut(["status" => $status]);
    }

    public function ajaxCategoryAdd(): void
    {
        $this->ajaxGuard();
        $data = ajaxJsonInput();
        $problem = $this->categories->add((string) ($data["name"] ?? ""), (string) ($data["type"] ?? ""));
        if ($problem !== "") {
            ajaxJsonOut(["error" => $problem], 400);
        }
        ajaxJsonOut(["added" => true], 201);
    }

    public function ajaxCategoryRemove(): void
    {
        $this->ajaxGuard();
        $data = ajaxJsonInput();
        $problem = $this->categories->remove((int) ($data["id"] ?? 0));
        if ($problem !== "") {
            ajaxJsonOut(["error" => $problem], 400);
        }
        ajaxJsonOut(["removed" => true]);
    }

    public function ajaxOrderStatus(): void
    {
        $this->ajaxGuard();
        $data = ajaxJsonInput();
        if (!$this->orders->setStatus((int) ($data["id"] ?? 0), (string) ($data["status"] ?? ""))) {
            ajaxJsonOut(["error" => "Order not found or invalid status"], 400);
        }
        ajaxJsonOut(["status" => $data["status"]]);
    }

    public function ajaxAssignRider(): void
    {
        $this->ajaxGuard();
        $data = ajaxJsonInput();
        if (!$this->orders->assignRider((int) ($data["order_id"] ?? 0), (int) ($data["rider_id"] ?? 0))) {
            ajaxJsonOut(["error" => "Could not assign this rider"], 400);
        }
        ajaxJsonOut(["assigned" => true]);
    }
}
