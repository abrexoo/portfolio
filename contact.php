<?php
$host = "localhost";
$user = "root";
$dbname = "portfolio_db";

mysqli_report(MYSQLI_REPORT_OFF);
$connection = @mysqli_connect($host, $user, "root") ?: @mysqli_connect($host, $user, "");

if (!$connection) {
    http_response_code(500);
    exit("Connection failed: " . mysqli_connect_error());
}

if (!mysqli_query($connection, "CREATE DATABASE IF NOT EXISTS `$dbname`")) {
    http_response_code(500);
    exit("DB error: " . mysqli_error($connection));
}
mysqli_select_db($connection, $dbname);
if (!mysqli_query($connection, "CREATE TABLE IF NOT EXISTS messages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(255) NOT NULL,
    message TEXT NOT NULL
)")) {
    http_response_code(500);
    exit("Table error: " . mysqli_error($connection));
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'] ?? '';
    $message = $_POST['message'] ?? '';

    $stmt = $connection->prepare('INSERT INTO messages (email, message) VALUES (?, ?)');
    if ($stmt && $stmt->bind_param('ss', $email, $message) && $stmt->execute()) {
        echo 'Message sent!';
    } else {
        http_response_code(500);
        echo 'Failed to send message: ' . mysqli_error($connection);
    }
}

mysqli_close($connection);
?>
