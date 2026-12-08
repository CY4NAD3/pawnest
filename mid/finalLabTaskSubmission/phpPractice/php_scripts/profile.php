<?php
// Profile card: variables first, then output
$name = "Azraful";
$id = "XX-XXXXX-X";          // replace with your real AIUB ID
$dept = "CSE";
$lang = "PHP";

/* Print the heading with the name,
   then the other details, then the name length */
echo "<h1>$name</h1>";
echo "ID: $id<br>";
echo "Department: " . $dept . "<br>";
echo "Favourite language: $lang<br>";
echo "Your name has " . strlen($name) . " characters";
?>
