<?php
$raw = "  welcome to aiub  ";
$clean = trim($raw);                              // remove spaces at both ends
echo $clean . "<br>";                             // trimmed text
echo strtoupper($clean) . "<br>";                 // trimmed text in upper case
echo strlen($clean) . "<br>";                     // its length
echo str_replace("WELCOME", "HELLO", strtoupper($clean));
?>
