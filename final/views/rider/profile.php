<?php
$pageTitle = "Profile";
$active = "profile";
$scripts = ["api.js", "rider-profile.js"];
require __DIR__ . "/../partials/rider_top.php";
?>

      <div class="box profile-box">

        <div class="profile-top">
          <div class="avatar"><?= e($initial) ?></div>
          <div>
            <h2>Rider profile</h2>
            <p>Keep your details up to date</p>
          </div>
        </div>

        <form novalidate>
          <label for="full-name">Full name</label>
          <input type="text" id="full-name" value="<?= e($rider["name"]) ?>">

          <label for="phone">Phone</label>
          <input type="text" id="phone" value="<?= e($rider["phone"]) ?>">

          <label for="email">Email (cannot be changed)</label>
          <input type="email" id="email" value="<?= e($rider["email"]) ?>" readonly>

          <label for="area">Delivery area</label>
          <select id="area">
<?php foreach (["Mirpur", "Dhanmondi", "Uttara", "Banani", "Gulshan"] as $a): ?>
            <option <?= $rider["delivery_area"] === $a ? "selected" : "" ?>><?= $a ?></option>
<?php endforeach; ?>
          </select>

          <label>Vehicle</label>
          <label class="choice"><input type="radio" name="vehicle" value="Bike" <?= $rider["vehicle"] !== "Bicycle" ? "checked" : "" ?>> Bike</label>
          <label class="choice"><input type="radio" name="vehicle" value="Bicycle" <?= $rider["vehicle"] === "Bicycle" ? "checked" : "" ?>> Bicycle</label>

          <br>
          <button type="button" id="save-btn">Save profile</button>
          <span id="save-msg"></span>
        </form>

      </div>

<?php require __DIR__ . "/../partials/rider_bottom.php"; ?>
