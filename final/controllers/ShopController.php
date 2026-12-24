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
