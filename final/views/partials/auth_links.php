<?php
// the Login button, or "My orders / Dashboard" + a Log out button when someone is logged in
$who = currentUser();
if ($who === null): ?>
<a href="<?= url("login") ?>" class="login-btn">Login</a>
<?php else: ?>
<?php if ($who["role"] === "customer"): ?>
<a href="<?= url("orders") ?>" class="login-btn">My orders</a>
<?php else: ?>
<a href="<?= url(roleHome($who["role"])) ?>" class="login-btn">Dashboard</a>
<?php endif; ?>
<form method="post" action="<?= url("logout") ?>" style="display:inline">
  <input type="hidden" name="csrf" value="<?= e(csrfToken()) ?>">
  <button type="submit" class="login-btn" style="background:none;cursor:pointer;font:inherit">Log out</button>
</form>
<?php endif; ?>
