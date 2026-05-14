<?php
$conn = mysqli_connect("localhost", "root", "", "banking_db");
if (!$conn) { die("Connection Failed: " . mysqli_connect_error()); }
session_start();
?>