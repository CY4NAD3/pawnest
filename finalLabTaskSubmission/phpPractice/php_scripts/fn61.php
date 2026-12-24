<?php
function addNumbers(int $a, int $b) {
    return $a + $b;
}
echo addNumbers(5, 5);
echo "<br>";

function multiply(int $a, int $b) {
    return $a * $b;
}
echo multiply(6, 7);
echo "<br>";

function isEven(int $n): bool {
    return $n % 2 == 0;
}
if (isEven(8)) {
    echo "8 is even";
}
?>
