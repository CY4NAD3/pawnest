<?php
// totals shown on this page are only a preview. The server adds them up again.
$subtotal = 0;
foreach ($items as $item) {
    $subtotal += $item["line_total"];
}
$fee = Cart::DELIVERY_FEE;
$type = $old["delivery_type"] ?? "home";
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="csrf-token" content="<?= e(csrfToken()) ?>">
  <title>Checkout | PawNest</title>
  <link rel="icon" href="PawNest_Assets/favicon/favicon.svg" type="image/svg+xml">
  <link rel="stylesheet" href="css/colors.css">
  <link rel="stylesheet" href="css/cart.css">
</head>
<body>
<?php $active = "cart"; require __DIR__ . "/partials/cart_header.php"; ?>

  <main class="cart-page">
    <div class="page-heading">
      <div><p class="eyebrow">PAWNEST CHECKOUT</p><h1>Checkout</h1>
      <p class="muted">Choose how you want to receive your order. You pay cash on delivery.</p></div>
      <a class="continue-link" href="<?= url("cart") ?>">← Back to cart</a>
    </div>

<?php if (count($items) === 0): ?>
    <section class="cart-panel">
      <div class="empty-state"><div class="empty-icon">🛒</div><h3>Your cart is empty</h3>
      <a class="primary-btn" href="<?= url("shop") ?>">Explore the shop</a></div>
    </section>
<?php else: ?>
    <form method="post" action="<?= url("checkout") ?>" id="checkoutForm" class="cart-layout" novalidate>
      <input type="hidden" name="csrf" value="<?= e(csrfToken()) ?>">

      <section class="cart-panel">
        <div class="panel-heading"><h2>Delivery</h2></div>

        <p class="form-error" id="error-general"><?= e($errors["general"] ?? "") ?></p>

        <label class="choice"><input type="radio" name="delivery_type" value="home" <?= $type === "home" ? "checked" : "" ?>> Home delivery (Tk <?= $fee ?>)</label>
        <label class="choice"><input type="radio" name="delivery_type" value="pickup" <?= $type === "pickup" ? "checked" : "" ?>> Shop pickup (free)</label>
        <p class="form-error" id="error-delivery_type"><?= e($errors["delivery_type"] ?? "") ?></p>

<?php if ($hasPet): ?>
        <p class="delivery-note">Your cart has a live pet. Live pets are handed over by local delivery or shop pickup only.</p>
<?php endif; ?>

        <div id="addressBox">
          <label for="address" class="field-label">Delivery address</label>
          <textarea id="address" name="address" rows="3" placeholder="House, road, area, city"><?= e($old["address"] ?? "") ?></textarea>
          <p class="form-error" id="error-address"><?= e($errors["address"] ?? "") ?></p>
        </div>

        <h3 class="field-label">Items</h3>
<?php foreach ($items as $item): ?>
        <div class="summary-line"><span><?= e($item["name"]) ?> × <?= $item["quantity"] ?></span><strong>Tk <?= number_format($item["line_total"]) ?></strong></div>
<?php endforeach; ?>
      </section>

      <aside class="summary-panel">
        <h2>Order Summary</h2>
        <div class="summary-line"><span>Subtotal</span><strong>Tk <?= number_format($subtotal) ?></strong></div>
        <div class="summary-line"><span>Delivery fee</span><strong id="fee" data-fee="<?= $fee ?>">Tk <?= $type === "home" ? $fee : 0 ?></strong></div>
        <div class="summary-line total"><span>Total</span><strong id="total" data-subtotal="<?= $subtotal ?>">Tk <?= number_format($subtotal + ($type === "home" ? $fee : 0)) ?></strong></div>
        <p class="delivery-note">Payment: cash on delivery or at pickup.</p>
        <button type="submit" id="place-btn" class="primary-btn full-width">Place order</button>
      </aside>
    </form>
<?php endif; ?>
  </main>
  <footer class="pn-footer">© 2026 PawNest. Made with care for pets.</footer>
  <script src="js/ajax.js"></script>
  <script src="js/checkout.js"></script>
</body>
</html>
