<?php
$servername = "localhost";
$dbusername = "root";
$dbpassword = "";
$dbname = "musicshop";
$conn = new mysqli($servername, $dbusername, $dbpassword, $dbname);


// Check connection
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
} 
$conn->set_charset("utf8mb4");
