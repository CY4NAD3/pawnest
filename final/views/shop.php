<?php
// one view for Shop, Dogs, Cats and Supplies. The controller sends the settings.
$ageLabel = $active === "dogs" ? "Puppy" : ($active === "cats" ? "Kitten" : "Puppy/Kitten");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="csrf-token" content="<?= e(csrfToken()) ?>">
  <title><?= e($title) ?> | PawNest</title>

  <link rel="icon" href="PawNest_Assets/favicon/favicon.svg" type="image/svg+xml">
  <link rel="stylesheet" href="css/colors.css">
  <link rel="stylesheet" href="css/shop.css">
  <script src="js/api.js" defer></script>
  <script src="js/shop.js" defer></script>
</head>
<body>

  <!--  Header  -->
  <header>
    <a href="<?= url("home") ?>">
      <img src="PawNest_Assets/logo/logo-horizontal.svg" alt="PawNest" class="logo">
    </a>

    <nav>
      <a href="<?= url("home") ?>">Home</a>
      <a href="<?= url("shop") ?>" <?= $active === "shop" ? 'class="active"' : "" ?>>Shop</a>
      <a href="<?= url("dogs") ?>" <?= $active === "dogs" ? 'class="active"' : "" ?>>Dogs</a>
      <a href="<?= url("cats") ?>" <?= $active === "cats" ? 'class="active"' : "" ?>>Cats</a>
      <a href="<?= url("supplies") ?>" <?= $active === "supplies" ? 'class="active"' : "" ?>>Supplies</a>
    </nav>

    <div class="header-right">
      <input type="text" id="search" placeholder="Search pets and supplies" value="<?= e($q) ?>">
      <a href="<?= url("cart") ?>" class="cart">🛒<span id="cart-count">0</span></a>
      <?php require __DIR__ . "/partials/auth_links.php"; ?>
    </div>
  </header>

  <!--  Main  -->
  <main>

    <!-- Filters (left side) -->
    <aside class="filters">
      <h2>Filters</h2>

<?php if (count($radios) > 0): ?>
      <h3>Category</h3>
      <label><input type="radio" name="category" value="All" checked> All</label>
<?php foreach ($radios as $c): ?>
      <label><input type="radio" name="category" value="<?= e($c["name"]) ?>"> <?= e($c["name"]) ?></label>
<?php endforeach; ?>
<?php endif; ?>

      <h3>Price</h3>
      <label>Min: Tk <span id="min-text"><?= number_format($minValue) ?></span></label>
      <input type="range" id="min-price" min="0" max="<?= $sliderMax ?>" step="<?= $sliderMax > 10000 ? 500 : 100 ?>" value="<?= $minValue ?>">
      <label>Max: Tk <span id="max-text"><?= number_format($maxValue) ?></span></label>
      <input type="range" id="max-price" min="0" max="<?= $sliderMax ?>" step="<?= $sliderMax > 10000 ? 500 : 100 ?>" value="<?= $maxValue ?>">

<?php if ($showAge): ?>
      <h3>Age</h3>
      <button class="age-btn active" data-age="young"><?= e($ageLabel) ?></button>
      <button class="age-btn" data-age="adult">Adult</button>
<?php endif; ?>

      <button id="apply-btn">Apply filters</button>
    </aside>

    <!-- Results (right side) -->
    <section class="results">

      <div class="results-top">
        <div>
          <h1 id="title"><?= e($title) ?></h1>
          <p><span id="count">0</span> <?= e($unit) ?> found</p>
        </div>

        <select id="sort">
          <option value="price-low">Sort: Price low to high</option>
          <option value="price-high">Sort: Price high to low</option>
          <option value="name">Sort: Name A to Z</option>
        </select>
      </div>

      <!-- the cards are made by shop.js from api.php?action=products -->
      <div class="grid" id="grid" data-category="<?= e($fixedCategory) ?>" data-type="<?= e($fixedType) ?>" data-age="<?= $showAge ? "yes" : "no" ?>"></div>

      <div class="pagination" id="pagination"></div>

    </section>
  </main>

</body>
</html>
