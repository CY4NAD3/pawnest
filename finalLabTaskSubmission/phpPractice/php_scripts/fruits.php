<?php
$fruits = ["Mango", "Banana", "Apple"];
echo $fruits[0] . "<br>";
echo count($fruits) . "<br>";

$fruits[] = "Orange";
echo $fruits[count($fruits) - 1] . "<br>";

$fruits[1] = "Guava";
var_dump($fruits);
?>
