<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <meta name="csrf-token"
          content="<?= e(csrfToken()) ?>">

    <title>PawNest - Home</title>

    <link rel="icon"
          href="PawNest_Assets/favicon/favicon.ico">

    <link rel="icon"
          type="image/svg+xml"
          href="PawNest_Assets/favicon/favicon.svg">

    <link rel="apple-touch-icon"
          href="PawNest_Assets/favicon/favicon-180.png">

    <link rel="stylesheet"
          href="css/style.css">

</head>

<body>

    <nav class="navbar">

        <div class="logo">

            <a href="<?= url("home") ?>">

                <img
                    src="PawNest_Assets/logo/logo-horizontal.svg"
                    alt="PawNest">

            </a>

        </div>

        <div class="nav-links">

            <a href="<?= url("home") ?>"
               class="active">
                Home
            </a>

            <a href="<?= url("shop") ?>">
                Shop
            </a>

            <a href="<?= url("dogs") ?>">
                Dogs
            </a>

            <a href="<?= url("cats") ?>">
                Cats
            </a>

            <a href="<?= url("supplies") ?>">
                Supplies
            </a>

        </div>

        <div class="nav-right">

            <form id="searchForm"
                  class="home-search"
                  method="GET"
                  action="index.php">

                <input type="hidden"
                       name="action"
                       value="home">

                <input type="hidden"
                       name="search"
                       value="1">

                <div class="search-field">

                    <input type="search"
                           id="searchBox"
                           name="q"
                           placeholder="Search pets and supplies"
                           aria-label="Search pets and supplies"
                           aria-describedby="searchError"
                           value="<?= e($searchValue) ?>"
                           maxlength="100"
                           required>

                    <small id="searchError"
                           class="search-error"
                           aria-live="polite">

                        <?= e($searchError) ?>

                    </small>

                </div>

                <button type="submit"
                        id="searchBtn"
                        class="small-btn">
                    Search
                </button>

            </form>

            <a href="<?= url("cart") ?>"
               class="cart"
               aria-label="Shopping cart">

                🛒

                <span id="cartCount">0</span>

            </a>

            <?php

                require __DIR__ .
                    "/partials/auth_links.php";

            ?>

        </div>

    </nav>


    <section class="hero">

        <div class="hero-text">

            <h1>
                Find your new<br>
                <span>best friend</span>
            </h1>

            <p>
                Adorable pets and everything they need,
                delivered or ready for pickup.
            </p>

            <div class="hero-buttons">

                <a href="<?= url("shop") ?>"
                   class="btn-main">

                    Shop pets

                </a>

                <a href="<?= url("supplies") ?>"
                   class="btn-outline">

                    Browse supplies

                </a>

            </div>

            <div class="tags">

                <span>Verified sellers</span>

                <span>Local delivery</span>

                <span>Cash on delivery</span>

            </div>

            <?php if ($lastVisit !== null): ?>

                <p class="last-visit">

                    Last visit:

                    <?= e(gmdate(
                        "d M Y, h:i A",
                        $lastVisit
                    )) ?> UTC

                </p>

            <?php endif; ?>

        </div>

        <div class="hero-image">

            <img
                src="PawNest_Assets/mascots/hero-dog-and-cat.svg"
                alt="PawNest dog and cat mascots">

        </div>

    </section>


    <section class="categories">

        <?php

        $categoryImages = [

            "Dogs" =>
                "PawNest_Assets/mascots/dog-golden.svg",

            "Cats" =>
                "PawNest_Assets/mascots/cat-orange.svg",

            "Food" =>
                "PawNest_Assets/products/dog-food-bag.svg",

            "Accessories" =>
                "PawNest_Assets/products/toy-ball.svg"
        ];

        ?>

        <?php foreach ($categories as $category): ?>

            <?php

            $name = $category["name"];

            $image = $categoryImages[$name]
                ?? "PawNest_Assets/logo/logo-icon.svg";

            if ($name === "Dogs") {

                $link = url("dogs");

            } elseif ($name === "Cats") {

                $link = url("cats");

            } elseif ($category["type"] === "supply") {

                $link = url("supplies", [
                    "q" => $name
                ]);

            } else {

                $link = url("shop", [
                    "q" => $name
                ]);
            }

            ?>

            <a href="<?= e($link) ?>"
               class="category-box">

                <img src="<?= e($image) ?>"
                     alt="<?= e($name) ?>">

                <?= e($name) ?>

            </a>

        <?php endforeach; ?>

        <?php if (empty($categories)): ?>

            <p class="home-status">

                No categories available.

            </p>

        <?php endif; ?>

    </section>


    <section class="featured">

        <div class="featured-title">

            <h2>Featured pets</h2>

            <a href="<?= url("shop") ?>">

                See all →

            </a>

        </div>

        <div id="cartMessage"
             class="cart-message"
             role="status"
             aria-live="polite">
        </div>

        <div class="pet-list"
             id="petList"
             aria-live="polite">

            <p class="home-status">

                Loading featured pets...

            </p>

        </div>

    </section>

    <script src="js/api.js"></script>

    <script src="js/home.js"></script>

</body>
</html>