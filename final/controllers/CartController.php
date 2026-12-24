<?php
// controllers/CartController.php - CONTROLLER: cart, checkout, my orders.
require_once __DIR__ . "/../models/Cart.php";
require_once __DIR__ . "/../models/GuestCart.php";
require_once __DIR__ . "/../models/Order.php";
require_once __DIR__ . "/../models/User.php";

class CartController
{
    private mysqli $conn;
    private Cart $cart;
    private GuestCart $guest;
    private Order $orders;
    private const DELIVERY_TYPES = ["home", "pickup"];

    public function __construct(mysqli $conn)
    {
        $this->conn   = $conn;
        $this->cart   = new Cart($conn);
        $this->guest  = new GuestCart($conn);
        $this->orders = new Order($conn);

        // SESSION: a guest who has just logged in as a customer keeps his cart
        $user = currentUser();
        if ($user !== null && $user["role"] === "customer" && $this->guest->count() > 0) {
            $this->guest->moveTo($this->cart, $user["id"]);
        }
    }

    // ---------- pages ----------
    // a guest may open the cart. Login is needed only for checkout
    public function cart(): void
    {
        if (currentUser() !== null) {
            needRole(["customer"], $this->conn);
        }
        render("cart", ["isGuest" => currentUser() === null]);
    }

    public function checkoutForm(): void
    {
        needRole(["customer"], $this->conn);
        $userId = currentUser()["id"];
        $notice = $this->cart->fixStock($userId);
        if ($notice !== "") {
            $this->backToCart($notice);
        }
        $user = (new User($this->conn))->find($userId);
        $this->showCheckout([], [
            // COOKIE: the delivery type the customer used last time
            "delivery_type" => readCookie("pn_delivery", self::DELIVERY_TYPES, "home"),
            "address" => $user["address"]
        ]);
    }

    // the normal form post. It is used only when JavaScript is off (Post / Redirect / Get)
    public function checkout(): void
    {
        needRole(["customer"], $this->conn);
        if (!csrfOk()) {
            http_response_code(403);
            $this->showCheckout(["general" => "Bad security token. Reload the page."], $_POST);
            return;
        }
        list($orderId, $errors, $stockProblem) = $this->placeOrder(currentUser()["id"], $_POST);
        if ($stockProblem !== "") {
            $this->backToCart($stockProblem);
        }
        if ($orderId > 0) {
            header("Location: " . url("orders", ["msg" => "placed"]));
            exit;
        }
        $this->showCheckout($errors, $_POST);
    }

    private function showCheckout(array $errors, array $old): void
    {
        $items = $this->cart->items(currentUser()["id"]);
        render("checkout", [
            "items" => $items, "hasPet" => $this->hasPet($items), "errors" => $errors,
            "old" => ["delivery_type" => clean($old["delivery_type"] ?? ""), "address" => clean($old["address"] ?? "")]
        ]);
    }

    // SESSION: the notice is kept for one request, the cart page shows it once
    private function backToCart(string $notice): void
    {
        $_SESSION["cart_notice"] = $notice;
        header("Location: " . url("cart"));
        exit;
    }

    // checks the input and saves the order. Used by the form and by the JSON API.
    // returns [ orderId, field errors, stock problem ]
    private function placeOrder(int $userId, array $input): array
    {
        $type    = clean($input["delivery_type"] ?? "");
        $address = clean($input["address"] ?? "");
        $errors = [];

        $notice = $this->cart->fixStock($userId);
        if ($notice !== "") {
            return [0, [], $notice];
        }
        if ($this->cart->count($userId) === 0) {
            $errors["general"] = "Your cart is empty.";
        }
        if (!in_array($type, self::DELIVERY_TYPES, true)) {
            $errors["delivery_type"] = "Choose home delivery or shop pickup.";
        }
        if ($type === "home") {
            if ($address === "") {
                $errors["address"] = "Delivery address is required.";
            } elseif (strlen($address) < 10 || strlen($address) > 255) {
                $errors["address"] = "Address must be 10 to 255 characters.";
            }
        } else {
            $address = "Shop pickup";
        }
        if (count($errors) > 0) {
            return [0, $errors, ""];
        }

        list($orderId, $problem) = $this->orders->create($userId, $type, $address);
        if ($problem !== "") {
            return [0, ["general" => $problem], ""];
        }
        saveCookie("pn_delivery", $type, 30);          // COOKIE: remember the choice for 30 days
        return [$orderId, [], ""];
    }

    public function orders(): void
    {
        needRole(["customer"], $this->conn);
        $messages = ["placed" => "Your order was placed. Pay cash on delivery."];
        $key = $_GET["msg"] ?? "";
        render("orders", [
            "orders" => $this->orders->forCustomer(currentUser()["id"]),
            "message" => (is_string($key) && isset($messages[$key])) ? $messages[$key] : ""
        ]);
    }

    private function hasPet(array $items): bool
    {
        foreach ($items as $item) {
            if ($item["type"] === "pet") {
                return true;
            }
        }
        return false;
    }

    // ---------- JSON API ----------
    // the user id of a customer, or 0 for a guest. Other roles get 403
    private function customerId(): int
    {
        if (currentUser() === null) {
            return 0;
        }
        return apiNeedRole(["customer"], $this->conn)["id"];
    }

    private function countFor(int $id): int
    {
        return $id > 0 ? $this->cart->count($id) : $this->guest->count();
    }

    public function apiCart(): void
    {
        $id = $this->customerId();
        $notice = $id > 0 ? $this->cart->fixStock($id) : $this->guest->fixStock();
        if (isset($_SESSION["cart_notice"])) {
            $notice = $_SESSION["cart_notice"];
            unset($_SESSION["cart_notice"]);
        }
        $items = $id > 0 ? $this->cart->items($id) : $this->guest->items();
        $subtotal = 0;
        foreach ($items as $item) {
            $subtotal += $item["line_total"];
        }
        $delivery = count($items) > 0 ? Cart::DELIVERY_FEE : 0;
        jsonOut(["items" => $items, "subtotal" => $subtotal, "delivery" => $delivery,
                 "total" => $subtotal + $delivery, "notice" => $notice]);
    }

    // sellers, riders and the admin have no cart: they get 0 (not an error)
    public function apiCartCount(): void
    {
        $user = currentUser();
        if ($user !== null && $user["role"] !== "customer") {
            jsonOut(["count" => 0]);
        }
        jsonOut(["count" => $this->countFor($user === null ? 0 : $user["id"])]);
    }

    public function apiAdd(): void
    {
        $id = $this->customerId();
        $productId = (int) (jsonInput()["product_id"] ?? 0);
        $problem = $id > 0 ? $this->cart->add($id, $productId) : $this->guest->add($productId);
        if ($problem !== "") {
            jsonOut(["error" => $problem], 400);
        }
        jsonOut(["count" => $this->countFor($id)], 201);
    }

    public function apiUpdate(): void
    {
        $id = $this->customerId();
        $data = jsonInput();
        $productId = (int) ($data["product_id"] ?? 0);
        $quantity  = (int) ($data["quantity"] ?? 0);
        $problem = $id > 0 ? $this->cart->setQuantity($id, $productId, $quantity) : $this->guest->setQuantity($productId, $quantity);
        if ($problem !== "") {
            jsonOut(["error" => $problem], 400);
        }
        jsonOut(["count" => $this->countFor($id)]);
    }

    public function apiRemove(): void
    {
        $id = $this->customerId();
        $productId = (int) (jsonInput()["product_id"] ?? 0);
        if ($id > 0) {
            $this->cart->remove($id, $productId);
        } else {
            $this->guest->remove($productId);
        }
        jsonOut(["count" => $this->countFor($id)]);
    }

    // place the order with AJAX: 201 saved, 400 wrong input, 409 the stock has changed
    public function apiCheckout(): void
    {
        $user = apiNeedRole(["customer"], $this->conn);
        list($orderId, $errors, $stockProblem) = $this->placeOrder($user["id"], jsonInput());
        if ($stockProblem !== "") {
            $_SESSION["cart_notice"] = $stockProblem;
            jsonOut(["error" => $stockProblem], 409);
        }
        if ($orderId === 0) {
            jsonOut(["errors" => $errors], 400);
        }
        jsonOut(["order_id" => $orderId], 201);
    }
}
