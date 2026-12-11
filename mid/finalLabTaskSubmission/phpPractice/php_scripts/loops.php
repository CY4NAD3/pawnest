<?php
// 1. numbers 1 to 10
$i = 1;
while ($i <= 10) {
    echo $i . "<br>";
    $i++;
}

// 2. sum of 1 to 100
$i = 1;
$sum = 0;
while ($i <= 100) {
    $sum += $i;
    $i++;
}
echo "Sum: $sum<br>";

// 3. countdown
$i = 5;
while ($i >= 1) {
    echo $i . "<br>";
    $i--;
}
echo "Go!";
?>
