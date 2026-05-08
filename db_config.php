<?php
$conn = new mysqli("localhost", "root", "", "collegedb"); // Database name collegedb
if ($conn->connect_error) { die("Connection failed: " . $conn->connect_error); }
?>