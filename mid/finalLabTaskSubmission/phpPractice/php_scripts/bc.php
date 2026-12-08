<?php
$total = 0;
foreach ([4, 8, 12, 16] as $n) {
    if ($n == 8) {
        continue;
    }
    $total += $n;
}
echo $total;
echo "<br>";
$total = 0;
foreach ([4, 8, 12, 16] as $n) {
    if ($n == 8) {
        break;
    }
    $total += $n;
}
echo $total;
?>
