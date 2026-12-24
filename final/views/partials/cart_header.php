<?php // header used by the cart, checkout and orders pages. $active = which link is bold ?>
  <header class="pn-header">
    <a href="<?= url("home") ?>"><img src="PawNest_Assets/logo/logo-horizontal.svg" alt="PawNest" class="logo"></a>
    <nav>
      <a href="<?= url("home") ?>">Home</a><a href="<?= url("shop") ?>">Shop</a>
      <a href="<?= url("dogs") ?>">Dogs</a><a href="<?= url("cats") ?>">Cats</a>
      <a href="<?= url("supplies") ?>">Supplies</a><a href="<?= url("cart") ?>" <?= $active === "cart" ? 'class="active"' : "" ?>>Cart</a>
    </nav>
    <div class="header-right"><?php require __DIR__ . "/auth_links.php"; ?></div>
  </header>
