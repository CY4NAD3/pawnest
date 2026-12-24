<?php

require_once __DIR__ . "/../models/Product.php";
require_once __DIR__ . "/../models/Category.php";

class ShopController
{
    private Product $products;
    private Category $categories;

    public function __construct(mysqli $conn)
    {
        $this->products = new Product($conn);
        $this->categories = new Category($conn);
    }

    public function home(): void
    {
        $searchValue = "";
        $searchError = "";
        $lastVisit = null;

        if (($_GET["search"] ?? "") === "1") {

            $input = $_GET["q"] ?? "";

            $searchValue = is_string($input)
                ? trim($input)
                : "";

            $ajax = ($_GET["ajax"] ?? "") === "1";

            if ($searchValue === "") {

                $searchError =
                    "Search keyword is required.";

            } elseif (
                preg_match(
                    '/\A[^\x00-\x1F\x7F]{1,100}\z/u',
                    $searchValue
                ) !== 1
            ) {

                $searchError =
                    "Enter a valid keyword within 100 characters.";
            }

            if ($searchError !== "") {

                if ($ajax) {

                    jsonOut([
                        "success" => false,
                        "error" => $searchError
                    ], 422);
                }

                http_response_code(422);

            } else {

                $destination = url("shop", [
                    "q" => $searchValue
                ]);

                if ($ajax) {

                    jsonOut([
                        "success" => true,
                        "redirect" => $destination
                    ]);
                }

                header("Location: " . $destination);
                exit;
            }

        } else {

            $now = time();

            $previous =
                $_COOKIE["pawnest_home_last_visit"] ?? "";

            if (is_string($previous)) {

                $timestamp = filter_var(
                    $previous,
                    FILTER_VALIDATE_INT
                );

                if (
                    $timestamp !== false &&
                    $timestamp > 0 &&
                    $timestamp <= $now
                ) {

                    $lastVisit = $timestamp;
                }
            }

            $path = rtrim(
                dirname(
                    $_SERVER["SCRIPT_NAME"] ?? "/index.php"
                ),
                "/"
            ) . "/";

            setcookie(
                "pawnest_home_last_visit",
                (string) $now,
                [
                    "expires" =>
                        $now + (30 * 24 * 60 * 60),

                    "path" => $path,

                    "httponly" => true,

                    "samesite" => "Lax",

                    "secure" =>
                        !empty($_SERVER["HTTPS"]) &&
                        strtolower($_SERVER["HTTPS"]) !== "off"
                ]
            );
        }

        render("home", [
            "categories" => $this->categories->all(),
            "searchValue" => $searchValue,
            "searchError" => $searchError,
            "lastVisit" => $lastVisit
        ]);
    }

    public function shop(): void
    {
        $this->shopPage(
            "Shop",
            "shop",
            "",
            "",
            $this->categories->all(),
            true,
            50000,
            0,
            30000
        );
    }

    public function dogs(): void
    {
        $this->shopPage(
            "Dogs",
            "dogs",
            "Dogs",
            "",
            [],
            true,
            50000,
            2000,
            30000
        );
    }

    public function cats(): void
    {
        $this->shopPage(
            "Cats",
            "cats",
            "Cats",
            "",
            [],
            true,
            50000,
            2000,
            30000
        );
    }

    public function supplies(): void
    {
        $this->shopPage(
            "Supplies",
            "supplies",
            "",
            "supply",
            $this->categories->ofType("supply"),
            false,
            10000,
            0,
            10000
        );
    }

    private function shopPage(
        $title,
        $active,
        $fixedCategory,
        $fixedType,
        $radios,
        $showAge,
        $sliderMax,
        $min,
        $max
    ): void
    {
        $q = $_GET["q"] ?? "";

        render("shop", [
            "title" => $title,
            "active" => $active,
            "fixedCategory" => $fixedCategory,
            "fixedType" => $fixedType,
            "radios" => $radios,
            "showAge" => $showAge,
            "sliderMax" => $sliderMax,
            "minValue" => $min,
            "maxValue" => $max,
            "q" => is_string($q) ? clean($q) : "",

            "unit" =>
                ($active === "dogs" || $active === "cats")
                ? "pets"
                : "items"
        ]);
    }

    public function apiProducts(): void
    {
        $min = filter_var(
            $_GET["min"] ?? 0,
            FILTER_VALIDATE_INT,
            [
                "options" => [
                    "default" => 0,
                    "min_range" => 0
                ]
            ]
        );

        $max = filter_var(
            $_GET["max"] ?? 1000000,
            FILTER_VALIDATE_INT,
            [
                "options" => [
                    "default" => 1000000,
                    "min_range" => 0
                ]
            ]
        );

        $page = filter_var(
            $_GET["page"] ?? 1,
            FILTER_VALIDATE_INT,
            [
                "options" => [
                    "default" => 1,
                    "min_range" => 1
                ]
            ]
        );

        $perPage = 9;

        $f = [
            "min" => $min,
            "max" => $max,
            "category" => $this->text("category"),
            "type" => $this->text("type"),
            "age" => $this->text("age"),
            "q" => $this->text("q"),
            "sort" => $this->text("sort")
        ];

        if ($f["category"] === "All") {

            $f["category"] = "";
        }

        if (
            !in_array(
                $f["type"],
                ["", "pet", "supply"],
                true
            )
        ) {

            jsonOut([
                "error" => "Invalid type"
            ], 400);
        }

        list($cards, $total) =
            $this->products->search(
                $f,
                $page,
                $perPage
            );

        jsonOut([
            "products" => $cards,
            "total" => $total,
            "page" => $page,
            "pages" => (int) ceil($total / $perPage)
        ]);
    }

    public function apiFeatured(): void
    {
        jsonOut([
            "products" => $this->products->featured()
        ]);
    }

    private function text($key): string
    {
        $value = $_GET[$key] ?? "";

        return is_string($value)
            ? clean($value)
            : "";
    }
}