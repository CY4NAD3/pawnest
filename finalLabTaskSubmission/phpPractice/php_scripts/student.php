<?php
$student = [
    "name" => "Azraful",
    "id"   => "XX-XXXXX-X",
    "dept" => "CSE",
    "cgpa" => 3.50
];
echo $student["name"] . "<br>";

foreach ($student as $key => $value) {
    echo "$key: $value<br>";
}

$student["semester"] = "Fall 2026-27";
$student["cgpa"] = 3.60;

echo "<hr>";
foreach ($student as $key => $value) {
    echo "$key: $value<br>";
}
?>
