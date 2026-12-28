<?php
// controllers/RiderController.php - CONTROLLER: rider deliveries, history and profile.
require_once __DIR__ . "/../models/Order.php";
require_once __DIR__ . "/../models/User.php";

class RiderController
{
    private mysqli $conn;
    private Order $orders;
    private User $users;

    public function __construct(mysqli $conn)
    {
        $this->conn = $conn;
        $this->orders = new Order($conn);
        $this->users = new User($conn);
    }

    // ---------- pages ----------
    public function deliveries(): void
    {
        needRole(["rider"], $this->conn);
        $riderId = currentUser()["id"];
        render("rider/deliveries", [
            "deliveries" => $this->orders->activeForRider($riderId),
            "stats" => $this->orders->riderStats($riderId),
            "riderName" => currentUser()["name"]
        ]);
    }

    public function delivered(): void
    {
        needRole(["rider"], $this->conn);
        $riderId = currentUser()["id"];
        render("rider/delivered", [
            "deliveries" => $this->orders->historyForRider($riderId),
            "stats" => $this->orders->riderStats($riderId),
            "riderName" => currentUser()["name"]
        ]);
    }

    public function profile(): void
    {
        needRole(["rider"], $this->conn);
        $profile = $this->users->find(currentUser()["id"]);
        render("rider/profile", ["profile" => $profile]);
    }

    // ---------- AJAX: rider delivery and profile updates ----------
    // A rider can only update an order assigned to his or her own account.
    public function ajaxNext(): void
    {
        $user = ajaxNeedRole(["rider"], $this->conn);
        $data = ajaxJsonInput();
        $orderId = (int) ($data["order_id"] ?? 0);
        $status = $this->orders->advance($orderId, $user["id"]);

        if ($status === "") {
            ajaxJsonOut(["error" => "This delivery cannot be updated."], 400);
        }
        ajaxJsonOut(["status" => $status]);
    }

    public function ajaxProfileSave(): void
    {
        $user = ajaxNeedRole(["rider"], $this->conn);
        $data = ajaxJsonInput();
        list($clean, $errors) = $this->users->validateRiderProfile($data);

        if (count($errors) > 0) {
            ajaxJsonOut(["errors" => $errors], 400);
        }

        $this->users->updateRiderProfile($user["id"], $clean);
        $_SESSION["name"] = $clean["name"];
        ajaxJsonOut(["saved" => true]);
    }
}
