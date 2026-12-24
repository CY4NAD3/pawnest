<?php
$statusText = [
    "ready" => "Assigned",
    "picked_up" => "Picked up",
    "out_for_delivery" => "Out for delivery"
];
$statusClass = [
    "ready" => "assigned",
    "picked_up" => "picked",
    "out_for_delivery" => "out"
];
$buttonText = [
    "ready" => "Mark picked up",
    "picked_up" => "Start delivery",
    "out_for_delivery" => "Mark delivered"
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="csrf-token" content="<?= e(csrfToken()) ?>">
  <title>My Deliveries | PawNest Rider</title>
  <link rel="icon" href="PawNest_Assets/favicon/favicon.svg" type="image/svg+xml">
  <link rel="stylesheet" href="css/colors.css">
  <link rel="stylesheet" href="css/rider.css">
  <script src="js/ajax.js" defer></script>
  <script src="js/rider.js" defer></script>
</head>
<body>
<div class="layout">
  <aside class="sidebar">
    <a href="<?= url("home") ?>"><img src="PawNest_Assets/logo/logo-horizontal.svg" alt="PawNest" class="logo"></a>
    <p class="role">RIDER</p>
    <a href="<?= url("rider") ?>" class="menu active"><span class="icon"></span>My deliveries</a>
    <a href="<?= url("rider-delivered") ?>" class="menu"><span class="icon"></span>Delivered</a>
    <a href="<?= url("rider-profile") ?>" class="menu"><span class="icon"></span>Profile</a>
  </aside>

  <div class="content">
    <header>
      <h1>Delivery Rider</h1>
      <div class="header-right">
        <form method="post" action="<?= url("logout") ?>">
          <input type="hidden" name="csrf" value="<?= e(csrfToken()) ?>">
          <button type="submit" class="logout-btn">Log out</button>
        </form>
        <div class="avatar"><?= e(strtoupper(substr($riderName, 0, 1))) ?></div>
      </div>
    </header>

    <main>
      <div class="stats">
        <div class="stat"><p>Assigned</p><h2><?= (int) $stats["assigned"] ?></h2></div>
        <div class="stat"><p>Delivered today</p><h2 id="delivered-count"><?= (int) $stats["today"] ?></h2></div>
        <div class="stat"><p>Pending</p><h2 id="pending-count"><?= (int) $stats["pending"] ?></h2></div>
      </div>

      <div class="box">
        <h2>Today's deliveries</h2>
<?php if (count($deliveries) === 0): ?>
        <p>No active deliveries have been assigned to you.</p>
<?php else: ?>
<?php foreach ($deliveries as $delivery): ?>
        <div class="delivery" data-order-id="<?= (int) $delivery["order_id"] ?>">
          <div class="delivery-info">
            <h3>#<?= (int) $delivery["order_id"] ?> · <?= e($delivery["delivery_address"]) ?></h3>
            <p><?= e($delivery["items"]) ?></p>
<?php if ((int) $delivery["has_pet"] === 1): ?>
            <span class="pill live-note">Live pet · handle with care</span>
<?php endif; ?>
          </div>
          <div class="delivery-status">
            <span class="pill <?= e($statusClass[$delivery["status"]] ?? "assigned") ?>"><?= e($statusText[$delivery["status"]] ?? $delivery["status"]) ?></span>
          </div>
          <button class="mark-btn" type="button" data-order-id="<?= (int) $delivery["order_id"] ?>" data-next="<?= e($buttonText[$delivery["status"]] ?? "Update delivery") ?>"><?= e($buttonText[$delivery["status"]] ?? "Update delivery") ?></button>
        </div>
<?php endforeach; ?>
<?php endif; ?>
        <p id="rider-message" role="status"></p>
      </div>
    </main>
  </div>
</div>
</body>
</html>
