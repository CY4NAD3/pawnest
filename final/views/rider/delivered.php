<?php
$pageTitle = "Delivered";
$active = "delivered";
$scripts = [];
require __DIR__ . "/../partials/rider_top.php";
?>

      <!-- Three number boxes -->
      <div class="stats">
        <div class="stat">
          <p>Total delivered</p>
          <h2><?= (int) $stats["delivered"] ?></h2>
        </div>
        <div class="stat">
          <p>This week</p>
          <h2><?= (int) $stats["week"] ?></h2>
        </div>
        <div class="stat">
          <p>Delivered today</p>
          <h2><?= (int) $stats["today"] ?></h2>
        </div>
      </div>

      <!-- Delivery history -->
      <div class="box">
        <h2>Delivery history</h2>

<?php if (count($history) === 0): ?>
        <p>No finished deliveries yet.</p>
<?php else: ?>
        <table>
          <tr>
            <th>ORDER</th>
            <th>AREA</th>
            <th>ITEMS</th>
            <th>DELIVERED AT</th>
            <th>STATUS</th>
          </tr>
<?php foreach ($history as $h): ?>
          <tr>
            <td><b>#<?= (int) $h["order_id"] ?></b></td>
            <td><?= e($h["delivery_address"]) ?></td>
            <td><?= e($h["items"]) ?></td>
            <td><?= e(date("d M, g:i A", strtotime($h["delivered_at"]))) ?></td>
            <td><span class="pill done">Delivered</span></td>
          </tr>
<?php endforeach; ?>
        </table>
<?php endif; ?>

      </div>

<?php require __DIR__ . "/../partials/rider_bottom.php"; ?>
