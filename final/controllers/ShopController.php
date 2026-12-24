<<<<<<< HEAD
<?php
// controllers/ShopController.php - CONTROLLER: home, shop, dogs, cats and supplies.
require_once __DIR__ . "/../models/Product.php";
require_once __DIR__ . "/../models/Category.php";

class ShopController
{
    private mysqli $conn;
    private Product $products;
    private Category $categories;

    public function __construct(mysqli $conn)
    {
        $this->conn = $conn;
        $this->products = new Product($conn);
        $this->categories = new Category($conn);
    }

    // ---------- pages ----------
    // The same shop view is used for all five pages. The database decides what appears.
    public function home(): void
    {
        $this->showShop("home");
    }

    public function shop(): void
    {
        $this->showShop("shop");
    }

    public function dogs(): void
    {
        $this->showShop("dogs");
    }

    public function cats(): void
    {
        $this->showShop("cats");
    }

    public function supplies(): void
    {
        $this->showShop("supplies");
    }

    private function showShop(string $scope): void
    {
        $settings = $this->pageSettings($scope);
        $categoryList = $settings["fixedType"] === "supply"
            ? $this->categories->ofType("supply")
            : $this->categories->all();
        if (!$settings["showCategories"]) {
            $categoryList = [];
        }
        $filters = [
            "min" => $settings["min"],
            "max" => $settings["max"],
            "category" => $settings["fixedCategory"],
            "type" => $settings["fixedType"],
            "age" => $settings["age"],
            "q" => "",
            "sort" => "price-low"
        ];
        list($items, $total) = $this->products->search($filters, 1, 9);

        render("shop", [
            "scope" => $scope,
            "pageTitle" => $settings["title"],
            "fixedCategory" => $settings["fixedCategory"],
            "fixedType" => $settings["fixedType"],
            "categories" => $categoryList,
            "minPrice" => $settings["min"],
            "maxPrice" => $settings["max"],
            "selectedAge" => $settings["age"],
            "items" => $items,
            "total" => $total
        ]);
    }

    // ---------- AJAX: filtered product cards ----------
    // index.php handles this AJAX action and returns the matching product cards.
    public function ajaxProducts(): void
    {
        $scope = clean($_GET["scope"] ?? "shop");
        if (!in_array($scope, ["home", "shop", "dogs", "cats", "supplies"], true)) {
            $scope = "shop";
        }
        $settings = $this->pageSettings($scope);

        $category = clean($_GET["category"] ?? "All");
        if ($category === "All" || $category === "") {
            $category = $settings["fixedCategory"];
        }
        if ($settings["fixedCategory"] !== "") {
            $category = $settings["fixedCategory"];
        }

        $allowedCategories = [];
        foreach ($this->categories->all() as $row) {
            if ($settings["fixedType"] === "" || $row["type"] === $settings["fixedType"]) {
                $allowedCategories[] = $row["name"];
            }
        }
        if ($category !== "" && !in_array($category, $allowedCategories, true)) {
            $category = $settings["fixedCategory"];
        }

        $age = clean($_GET["age"] ?? $settings["age"]);
        if (!in_array($age, ["", "young", "adult"], true)) {
            $age = $settings["age"];
        }
        $min = max(0, (int) ($_GET["min"] ?? $settings["min"]));
        $max = max($min, (int) ($_GET["max"] ?? $settings["max"]));
        $search = substr(clean($_GET["q"] ?? ""), 0, 60);
        $sort = clean($_GET["sort"] ?? "price-low");
        $page = max(1, (int) ($_GET["page"] ?? 1));

        list($items, $total) = $this->products->search([
            "min" => $min,
            "max" => $max,
            "category" => $category,
            "type" => $settings["fixedType"],
            "age" => $age,
            "q" => $search,
            "sort" => $sort
        ], $page, 9);

        $pages = (int) ceil($total / 9);
        header("Content-Type: text/html; charset=UTF-8");
        render("partials/product_cards", [
            "items" => $items,
            "total" => $total,
            "page" => $page,
            "pages" => $pages
        ]);
    }

    // The filter limits and default values come from the midterm page design.
    private function pageSettings(string $scope): array
    {
        $settings = [
            "title" => "Shop",
            "fixedCategory" => "",
            "fixedType" => "",
            "min" => 0,
            "max" => 30000,
            "age" => "young",
            "showCategories" => true
        ];

        if ($scope === "dogs") {
            $settings["title"] = "Dogs";
            $settings["fixedCategory"] = "Dogs";
            $settings["fixedType"] = "pet";
            $settings["min"] = 2000;
            $settings["max"] = 30000;
            $settings["showCategories"] = false;
        } elseif ($scope === "cats") {
            $settings["title"] = "Cats";
            $settings["fixedCategory"] = "Cats";
            $settings["fixedType"] = "pet";
            $settings["min"] = 2000;
            $settings["max"] = 30000;
            $settings["showCategories"] = false;
        } elseif ($scope === "supplies") {
            $settings["title"] = "Supplies";
            $settings["fixedType"] = "supply";
            $settings["min"] = 0;
            $settings["max"] = 10000;
            $settings["age"] = "";
        }

        return $settings;
    }
}
=======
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
>>>>>>> 273cd7c09989b8613565d4bc2fe20b571cfee1fa
