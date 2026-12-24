<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="csrf-token" content="<?= e(csrfToken()) ?>">
  <title>Profile | PawNest Rider</title>
  <link rel="icon" href="PawNest_Assets/favicon/favicon.svg" type="image/svg+xml">
  <link rel="stylesheet" href="css/colors.css">
  <link rel="stylesheet" href="css/rider.css">
  <script src="js/ajax.js" defer></script>
  <script src="js/rider-profile.js" defer></script>
</head>
<body>
<div class="layout">
  <aside class="sidebar">
    <a href="<?= url("home") ?>"><img src="PawNest_Assets/logo/logo-horizontal.svg" alt="PawNest" class="logo"></a>
    <p class="role">RIDER</p>
    <a href="<?= url("rider") ?>" class="menu"><span class="icon"></span>My deliveries</a>
    <a href="<?= url("rider-delivered") ?>" class="menu"><span class="icon"></span>Delivered</a>
    <a href="<?= url("rider-profile") ?>" class="menu active"><span class="icon"></span>Profile</a>
  </aside>

  <div class="content">
    <header>
      <h1>Delivery Rider</h1>
      <div class="header-right">
        <form method="post" action="<?= url("logout") ?>">
          <input type="hidden" name="csrf" value="<?= e(csrfToken()) ?>">
          <button type="submit" class="logout-btn">Log out</button>
        </form>
        <div class="avatar"><?= e(strtoupper(substr($profile["name"], 0, 1))) ?></div>
      </div>
    </header>

    <main>
      <div class="box profile-box">
        <div class="profile-top">
          <div class="avatar"><?= e(strtoupper(substr($profile["name"], 0, 1))) ?></div>
          <div>
            <h2>Rider profile</h2>
            <p>Keep your details up to date</p>
          </div>
        </div>

        <form id="rider-profile-form">
          <label for="full-name">Full name</label>
          <input type="text" id="full-name" value="<?= e($profile["name"]) ?>" maxlength="100" required>
          <p class="field-error" id="error-name"></p>

          <label for="phone">Phone</label>
          <input type="text" id="phone" value="<?= e($profile["phone"]) ?>" maxlength="20" required>
          <p class="field-error" id="error-phone"></p>

          <label for="email">Email</label>
          <input type="email" id="email" value="<?= e($profile["email"]) ?>" readonly>

          <label for="area">Delivery area</label>
          <select id="area">
<?php foreach (["Mirpur", "Dhanmondi", "Uttara", "Banani", "Gulshan"] as $area): ?>
            <option value="<?= e($area) ?>" <?= $profile["delivery_area"] === $area ? "selected" : "" ?>><?= e($area) ?></option>
<?php endforeach; ?>
          </select>
          <p class="field-error" id="error-area"></p>

          <label>Vehicle</label>
          <label class="choice"><input type="radio" name="vehicle" value="Bike" <?= $profile["vehicle"] === "Bike" ? "checked" : "" ?>> Bike</label>
          <label class="choice"><input type="radio" name="vehicle" value="Bicycle" <?= $profile["vehicle"] === "Bicycle" ? "checked" : "" ?>> Bicycle</label>
          <p class="field-error" id="error-vehicle"></p>

          <br>
          <button type="submit" id="save-btn">Save profile</button>
          <span id="save-msg" role="status"></span>
        </form>
      </div>
    </main>
  </div>
</div>
</body>
</html>
