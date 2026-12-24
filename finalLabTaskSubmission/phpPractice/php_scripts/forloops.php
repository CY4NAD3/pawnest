<?php
// 7 times table
for ($i = 1; $i <= 10; $i++) {
    echo "7 x $i = " . (7 * $i) . "<br>";
}

// even numbers 2..20 on one line
for ($i = 2; $i <= 20; $i += 2) {
    echo $i . " ";
}
echo "<br>";

// colours as bullet list
$colors = ["red", "green", "blue", "yellow"];
echo "<ul>";
foreach ($colors as $c) {
    echo "<li>$c</li>";
}
echo "</ul>";

// marks and total
$marks = ["Math" => 80, "English" => 75, "Physics" => 90];
$total = 0;
foreach ($marks as $subject => $m) {
    echo "$subject: $m &nbsp; ";
    $total += $m;
}
echo "Total: $total";
?>
