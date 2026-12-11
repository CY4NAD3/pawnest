<?php
echo strlen("Bangladesh") . "<br>";
echo strtoupper("php class") . "<br>";
echo str_replace("cat", "dog", "I have a cat") . "<br>";
echo "[" . trim("  AIUB  ") . "]<br>";
echo count([4, 8, 15, 16, 23, 42]) . "<br>";
var_dump(in_array("PHP", ["HTML", "CSS", "JS"]));
var_dump(isset($zz));
var_dump(empty(0));

$raw = "  welcome to aiub  ";
$clean = trim($raw);
echo $clean . "<br>";
echo strtoupper($clean) . "<br>";
echo strlen($clean) . "<br>";
echo str_replace("WELCOME", "HELLO", strtoupper($clean));
?>
