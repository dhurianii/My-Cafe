<?php
$conn = new mysqli("localhost", "root", "", "cafe_management");

if ($conn->connect_error) {
    die("Connection Failed: " . $conn->connect_error);
}
?>