<?php
// Student result page
$name = "Nadia Rahman";
$id = "23-45678-1";
$dept = "CSE";

$marks = [
    "Programming"      => 78,
    "Web Technologies" => 85,
    "Database"         => 69,
    "Mathematics"      => 74,
    "English"          => 81
];

function average(array $marks): float {
    $sum = 0;
    foreach ($marks as $m) {
        $sum += $m;
    }
    return $sum / count($marks);
}

$avg = average($marks);

if ($avg >= 80) {
    $grade = "A+";
} elseif ($avg >= 70) {
    $grade = "A";
} elseif ($avg >= 60) {
    $grade = "B";
} elseif ($avg >= 50) {
    $grade = "C";
} else {
    $grade = "F";
}

echo "<h2>$name | $id | $dept</h2>";
echo "<table border='1' cellpadding='6'>";
echo "<tr><th>Course</th><th>Mark</th></tr>";
foreach ($marks as $course => $mark) {
    echo "<tr><td>$course</td><td>$mark</td></tr>";
}
echo "</table>";
echo "<p>Average: $avg</p>";
echo "<p>Grade: $grade</p>";
?>
