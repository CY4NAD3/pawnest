<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="csrf-token" content="<?= e(csrfToken()) ?>">
  <title>Your Cart | PawNest</title>
  <link rel="icon" href="PawNest_Assets/favicon/favicon.svg" type="image/svg+xml">
  <link rel="stylesheet" href="css/colors.css">
  <link rel="stylesheet" href="css/cart.css">
  <script src="js/ajax.js" defer></script>
  <script src="js/cart.js" defer></script>
</head>
<body>
<?php $active = "cart"; require __DIR__ . "/partials/cart_header.php"; ?>

  <main class="cart-page">
    <div class="page-heading">
      <div><p class="eyebrow">PAWNEST SHOPPING</p><h1>Your Shopping Cart</h1>
      <p class="muted">Review your selected pets and supplies before checkout.</p></div>
      <a class="continue-link" href="<?= url("shop") ?>">← Continue shopping</a>
    </div>

    <div class="cart-layout">
      <section class="cart-panel">
        <div class="panel-heading"><h2>Cart Items</h2><span id="item-count">0 items</span></div>
        <!-- the rows are made by cart.js from index.php?action=ajax-cart -->
        <div id="cart-items"></div>
        <div id="empty-cart" class="empty-state" hidden>
          <div class="empty-icon">🛒</div><h3>Your cart is empty</h3>
          <p>Looks like you haven't added anything yet.</p><a class="primary-btn" href="<?= url("shop") ?>">Explore the shop</a>
        </div>
      </section>

      <aside class="summary-panel">
        <h2>Order Summary</h2>
        <div class="summary-line"><span>Subtotal</span><strong id="subtotal">Tk 0</strong></div>
        <div class="summary-line"><span>Delivery fee</span><strong id="delivery">Tk 0</strong></div>
        <div class="summary-line total"><span>Total</span><strong id="total">Tk 0</strong></div>
        <p class="delivery-note">Home delivery costs Tk 100. Shop pickup is free: you choose at checkout.</p>
        <button id="checkout-btn" class="primary-btn full-width">Proceed to Checkout</button>
<?php if ($isGuest): ?>
        <p class="delivery-note">You need to log in to check out. Your cart will be kept.</p>
<?php endif; ?>
        <p id="checkout-message" class="message" role="status"></p>
      </aside>
    </div>
  </main>
  <footer class="pn-footer">© 2026 PawNest. Made with care for pets.</footer>
</body>
</html>
