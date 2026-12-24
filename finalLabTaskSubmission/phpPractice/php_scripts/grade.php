<?php
$marks = [85, 72, 65, 55, 30];
foreach ($marks as $mark) {
    if ($mark >= 80) {
        $grade = "A+";
    } elseif ($mark >= 70) {
        $grade = "A";
    } elseif ($mark >= 60) {
        $grade = "B";
    } elseif ($mark >= 50) {
        $grade = "C";
    } else {
        $grade = "F";
    }
    echo "Mark $mark: Grade $grade<br>";
}
?>
