<?php
$host = "localhost";
$user = "root";
$dbname = "portfolio_db";

mysqli_report(MYSQLI_REPORT_OFF);
$connection = @mysqli_connect($host, $user, "root") ?: @mysqli_connect($host, $user, "");
$createtable = "CREATE TABLE IF NOT EXISTS messages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(255) NOT NULL,
    message TEXT NOT NULL
)";
$createDB = "CREATE DATABASE IF NOT EXISTS `$dbname`";

if (!$connection) {
    echo "Connection error: " . mysqli_connect_error($connection);
}

if (!mysqli_query($connection, $createDB)) {
    echo "DB error: " . mysqli_error($connection);
}

mysqli_select_db($connection, $dbname);
if (!mysqli_query($connection, $createtable)) {
    echo "Table error: " . mysqli_error($connection);
}

$email = $_POST['email'];
$message = $_POST['message'];

$qry = mysqli_query($connection, "INSERT INTO messages (email, message) VALUES ('$email', '$message')");

if ($qry) {
    echo 'Message sent!';
} else {
    echo 'Failed to send message: ' . mysqli_error($connection);
}

mysqli_close($connection);
?>
