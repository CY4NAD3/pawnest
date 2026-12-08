<?php
$role = "teacher";
switch ($role) {
    case "admin":
        echo "Can manage all pages";
        break;
    case "teacher":
        echo "Can enter marks";
        break;
    case "student":
        echo "Can view own result";
        break;
    default:
        echo "Guest: please log in";
}
?>
