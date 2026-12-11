<?php
$role = "teacher";
echo match ($role) {
    "admin"   => "Can manage all pages",
    "teacher" => "Can enter marks",
    "student" => "Can view own result",
    default   => "Guest: please log in",
};
?>
