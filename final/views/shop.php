<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="csrf-token" content="<?= e(csrfToken()) ?>">
  <title><?= e($pageTitle) ?> | PawNest</title>
  <link rel="icon" href="PawNest_Assets/favicon/favicon.svg" type="image/svg+xml">
  <link rel="stylesheet" href="css/colors.css">
  <link rel="stylesheet" href="css/shop.css">
  <script src="js/ajax.js" defer></script>
  <script src="js/shop.js" defer></script>
</head>
<body>
  <header>
    <a href="<?= url("home") ?>">
      <img src="PawNest_Assets/logo/logo-horizontal.svg" alt="PawNest" class="logo">
    </a>

    <nav>
      <a href="<?= url("home") ?>" class="<?= $scope === "home" ? "active" : "" ?>">Home</a>
      <a href="<?= url("shop") ?>" class="<?= $scope === "shop" ? "active" : "" ?>">Shop</a>
      <a href="<?= url("dogs") ?>" class="<?= $scope === "dogs" ? "active" : "" ?>">Dogs</a>
      <a href="<?= url("cats") ?>" class="<?= $scope === "cats" ? "active" : "" ?>">Cats</a>
      <a href="<?= url("supplies") ?>" class="<?= $scope === "supplies" ? "active" : "" ?>">Supplies</a>
    </nav>

    <div class="header-right">
      <input type="text" id="search" placeholder="Search pets and supplies" value="<?= e($searchValue) ?>">
      <a href="<?= url("cart") ?>" class="cart">🛒<span id="cart-count">0</span></a>
<?php if (currentUser() === null): ?>
      <a href="login.php" class="login-btn">Login</a>
<?php else: ?>
      <a href="<?= url("orders") ?>" class="login-btn">My account</a>
<?php endif; ?>
    </div>
  </header>

  <main>
    <aside class="filters">
      <h2>Filters</h2>

<?php if ($scope === "home" || $scope === "shop" || $scope === "supplies"): ?>
      <h3>Category</h3>
      <label><input type="radio" name="category" value="All" checked> All</label>
<?php foreach ($categories as $category): ?>
      <label><input type="radio" name="category" value="<?= e($category["name"]) ?>"> <?= e($category["name"]) ?></label>
<?php endforeach; ?>
<?php endif; ?>

      <h3>Price</h3>
      <label>Min: Tk <span id="min-text"><?= number_format($minPrice) ?></span></label>
      <input type="range" id="min-price" min="0" max="<?= $scope === "supplies" ? 10000 : 50000 ?>" step="<?= $scope === "supplies" ? 100 : 500 ?>" value="<?= (int) $minPrice ?>">
      <label>Max: Tk <span id="max-text"><?= number_format($maxPrice) ?></span></label>
      <input type="range" id="max-price" min="0" max="<?= $scope === "supplies" ? 10000 : 50000 ?>" step="<?= $scope === "supplies" ? 100 : 500 ?>" value="<?= (int) $maxPrice ?>">

<?php if ($scope !== "supplies"): ?>
      <h3>Age</h3>
<?php if ($scope === "dogs"): ?>
      <button class="age-btn <?= $selectedAge === "young" ? "active" : "" ?>" type="button" data-age="young">Puppy</button>
<?php elseif ($scope === "cats"): ?>
      <button class="age-btn <?= $selectedAge === "young" ? "active" : "" ?>" type="button" data-age="young">Kitten</button>
<?php else: ?>
      <button class="age-btn <?= $selectedAge === "young" ? "active" : "" ?>" type="button" data-age="young">Puppy/Kitten</button>
<?php endif; ?>
      <button class="age-btn <?= $selectedAge === "adult" ? "active" : "" ?>" type="button" data-age="adult">Adult</button>
<?php endif; ?>

      <button id="apply-btn" type="button">Apply filters</button>
    </aside>

    <section class="results" id="shop-page" data-scope="<?= e($scope) ?>" data-fixed-category="<?= e($fixedCategory) ?>" data-fixed-type="<?= e($fixedType) ?>">
      <div class="results-top">
        <div>
          <h1 id="title" data-fixed="<?= $fixedCategory !== "" || $scope === "supplies" ? "yes" : "no" ?>"><?= e($pageTitle) ?></h1>
          <p><span id="count"><?= (int) $total ?></span> items found</p>
        </div>

        <select id="sort">
          <option value="price-low">Sort: Price low to high</option>
          <option value="price-high">Sort: Price high to low</option>
          <option value="name">Sort: Name A to Z</option>
        </select>
      </div>

<?php
$pages = (int) ceil($total / 9);
$page = 1;
require __DIR__ . "/partials/product_cards.php";
?>
      <div class="pagination" id="pagination"></div>
      <p id="shop-message" role="status"></p>
    </section>
  </main>
</body>
</html>
