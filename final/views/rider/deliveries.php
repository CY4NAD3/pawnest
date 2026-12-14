<?php
$pageTitle = "My deliveries";
$active = "deliveries";
$scripts = ["api.js", "rider.js"];
require __DIR__ . "/../partials/rider_top.php";
?>

      <!-- Three number boxes -->
      <div class="stats">
        <div class="stat">
          <p>Assigned</p>
          <h2 id="assigned-count">0</h2>
        </div>
        <div class="stat">
          <p>Delivered today</p>
          <h2 id="delivered-count">0</h2>
        </div>
        <div class="stat">
          <p>Pending</p>
          <h2 id="pending-count">0</h2>
        </div>
      </div>

      <!-- the deliveries are made by rider.js from api.php?action=rider-deliveries -->
      <div class="box">
        <h2>Today's deliveries</h2>
        <div id="delivery-list"></div>
        <p id="no-deliveries" style="display:none">No deliveries right now. Enjoy the break!</p>
      </div>

<?php require __DIR__ . "/../partials/rider_bottom.php"; ?>
