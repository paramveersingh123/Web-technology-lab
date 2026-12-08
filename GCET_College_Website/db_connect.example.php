<?php

$host = "localhost";
$username = "root";
$password = "YOUR_MYSQL_PASSWORD";
$database = "college_db";

$conn = new mysqli($host, $username, $password, $database);

if ($conn->connect_error) {
    die("Database connection failed.");
}

?>