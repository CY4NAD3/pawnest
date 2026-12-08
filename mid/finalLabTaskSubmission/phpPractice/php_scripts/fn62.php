<?php
function greet(string $name, string $time = "morning"): string {
    return "Good $time, $name!";
}
function discount(float $price, float $percent = 10): float {
    return $price - ($price * $percent / 100);
}
echo greet("Nadia") . "<br>";
echo greet("Karim", "evening") . "<br>";
echo discount(200) . "<br>";
echo discount(200, 25);
?>
