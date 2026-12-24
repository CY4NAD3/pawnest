<?php
function total($price, $tax) {
    return $price + $price * $tax;
}
echo total(100, 0.1);
?>
