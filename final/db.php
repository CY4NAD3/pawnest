<?php
// db.php - the ONE connection file (same template as DBBasic config.php), required by the page controller and its models.
// $conn is the mysqli connection that is passed to every controller and model.
date_default_timezone_set("Asia/Dhaka");                     // PHP and MySQL must use the same clock
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);   // errors become exceptions (caught below / in the models)

try {
    $conn = new mysqli("localhost", "root", "", "pawnest");   // XAMPP default: user root, no password
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }
    $conn->set_charset("utf8mb4");
    $conn->query("SET time_zone = '+06:00'");                // Bangladesh time
} catch (mysqli_sql_exception $e) {
    error_log($e->getMessage());               // details go to the log, not the page
    http_response_code(500);
    die("Connection failed. Is MySQL running in XAMPP and is the pawnest database imported?");
}
?>
