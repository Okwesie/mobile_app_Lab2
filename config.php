<?php

//Database configuration

$host = "localhost";
$username = "caleb.arthur";
$password = "Calebkojo@12";
$database = "mobileapps_2026B_caleb_arthur";

//create connection
$conn = new mysqli($host, $username, $password, $database);

// Check connection
if ($conn->connect_error) {
    http_response_code(500);
    echo json_encode([
        "success" => false,
        "error" => "Database connection failed: " . $conn->connect_error
    ]);
    exit;
}

//seting charset to handle special characters
$conn->set_charset("utf8");

?>