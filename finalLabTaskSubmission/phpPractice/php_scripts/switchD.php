<?php
$n = "2";
switch ($n) {
    case 2: echo "switch matched case 2<br>"; break;
    default: echo "switch: no match<br>";
}
echo match ($n) {
    2 => "match matched 2",
    default => "match: no match (strict ===)",
};
?>
