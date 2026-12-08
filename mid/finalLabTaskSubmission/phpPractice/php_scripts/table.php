<?php
$evens = [];
echo "<table border='1' cellpadding='6'>";
echo "<tr><th>Number</th><th>Type</th></tr>";
for ($i = 1; $i <= 10; $i++) {
    if ($i % 2 == 0) {
        $type = "even";
        $evens[] = $i;
    } else {
        $type = "odd";
    }
    echo "<tr><td>$i</td><td>$type</td></tr>";
}
echo "</table>";

$total = 0;
foreach ($evens as $e) {
    $total += $e;
}
echo "Total of even numbers: $total";
?>
