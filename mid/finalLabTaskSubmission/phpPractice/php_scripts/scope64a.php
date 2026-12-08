<?php
$tax = 0.1;                       // global variable

function total($price) {
    return $price + $price * $tax;
}
echo total(100);
?>
