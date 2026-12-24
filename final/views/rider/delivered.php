<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="csrf-token" content="<?= e(csrfToken()) ?>">
  <title>Delivered | PawNest Rider</title>
  <link rel="icon" href="PawNest_Assets/favicon/favicon.svg" type="image/svg+xml">
  <link rel="stylesheet" href="css/colors.css">
  <link rel="stylesheet" href="css/rider.css">
</head>
<body>
<div class="layout">
  <aside class="sidebar">
    <a href="<?= url("home") ?>"><img src="PawNest_Assets/logo/logo-horizontal.svg" alt="PawNest" class="logo"></a>
    <p class="role">RIDER</p>
    <a href="<?= url("rider") ?>" class="menu"><span class="icon"></span>My deliveries</a>
    <a href="<?= url("rider-delivered") ?>" class="menu active"><span class="icon"></span>Delivered</a>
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
        <div class="stat"><p>Total delivered</p><h2><?= (int) $stats["delivered"] ?></h2></div>
        <div class="stat"><p>This week</p><h2><?= (int) $stats["week"] ?></h2></div>
        <div class="stat"><p>Delivered today</p><h2><?= (int) $stats["today"] ?></h2></div>
      </div>

      <div class="box">
        <h2>Delivery history</h2>
<?php if (count($deliveries) === 0): ?>
        <p>You have not delivered any orders yet.</p>
<?php else: ?>
        <table>
          <tr>
            <th>ORDER</th>
            <th>AREA</th>
            <th>ITEMS</th>
            <th>DELIVERED AT</th>
            <th>STATUS</th>
          </tr>
<?php foreach ($deliveries as $delivery): ?>
          <tr>
            <td><b>#<?= (int) $delivery["order_id"] ?></b></td>
            <td><?= e($delivery["delivery_address"]) ?></td>
            <td><?= e($delivery["items"]) ?></td>
            <td><?= e(date("d M Y, h:i A", strtotime($delivery["delivered_at"]))) ?></td>
            <td><span class="pill done">Delivered</span></td>
          </tr>
<?php endforeach; ?>
        </table>
<?php endif; ?>
      </div>
    </main>
  </div>
</div>
</body>
</html>
