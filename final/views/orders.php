<?php
// text for the status values of the orders table
$statusText = [
    "pending" => "Pending", "processing" => "Processing", "ready" => "Ready",
    "picked_up" => "Picked up", "out_for_delivery" => "Out for delivery",
    "delivered" => "Delivered", "cancelled" => "Cancelled"
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="csrf-token" content="<?= e(csrfToken()) ?>">
  <title>My Orders | PawNest</title>
  <link rel="icon" href="PawNest_Assets/favicon/favicon.svg" type="image/svg+xml">
  <link rel="stylesheet" href="css/colors.css">
  <link rel="stylesheet" href="css/cart.css">
  <script src="js/ajax.js" defer></script>
</head>
<body>
<?php $active = "orders"; require __DIR__ . "/partials/cart_header.php"; ?>

  <main class="cart-page">
    <div class="page-heading">
      <div><p class="eyebrow">PAWNEST ORDERS</p><h1>My Orders</h1>
      <p class="muted">Follow your orders from the shop to your door.</p></div>
      <a class="continue-link" href="<?= url("shop") ?>">← Continue shopping</a>
    </div>

<?php if ($message !== ""): ?>
    <p class="form-ok"><?= e($message) ?></p>
<?php endif; ?>

    <section class="cart-panel">
<?php if (count($orders) === 0): ?>
      <div class="empty-state"><div class="empty-icon">📦</div><h3>No orders yet</h3>
      <a class="primary-btn" href="<?= url("shop") ?>">Explore the shop</a></div>
<?php else: ?>
      <table class="orders-table">
        <tr><th>Order</th><th>Date</th><th>Items</th><th>Delivery</th><th>Total</th><th>Status</th></tr>
<?php foreach ($orders as $o): ?>
        <tr>
          <td>#<?= (int) $o["order_id"] ?></td>
          <td><?= e(substr($o["created_at"], 0, 10)) ?></td>
          <td><?= e($o["items"]) ?></td>
          <td><?= $o["delivery_type"] === "home" ? "Home" : "Pickup" ?></td>
          <td>Tk <?= number_format($o["total_amount"]) ?></td>
          <td><span class="order-status <?= e($o["status"]) ?>"><?= e($statusText[$o["status"]] ?? $o["status"]) ?></span></td>
        </tr>
<?php endforeach; ?>
      </table>
<?php endif; ?>
    </section>
  </main>
  <footer class="pn-footer">© 2026 PawNest. Made with care for pets.</footer>
</body>
</html>
