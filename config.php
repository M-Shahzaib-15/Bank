
<?php
session_start();

$conn = new mysqli("localhost", "root", "", "bank_system");

if ($conn->connect_error) {
    die("Database Connection Failed");
}

$conn->set_charset("utf8mb4");
?>
