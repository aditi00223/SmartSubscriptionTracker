<?php
$host = "localhost";
$user = "root";
$password = "";
$database = "subscription_db";

$conn = mysqli_connect($host, $user, $password, $database);

if (!$conn) {
    die(json_encode(["error" => "Connection failed: " . mysqli_connect_error()]));
}
?>