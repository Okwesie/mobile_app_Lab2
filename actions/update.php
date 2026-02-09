<?php

//update a book
//Method: Post
//Params: id, title, author, price
//Returns: success status 

header("Content-Type: application/json");

//Only allow POST requests
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    http_response_code(405);
    echo json_encode([
        "success" => false,
        "error" => "Method not allowed"
    ]);
    exit;
}

// Load database connection
require_once __DIR__ . "/../config.php";

// Validate input 
$id = isset($_POST['id']) ? trim($_POST['id']) : '';
$title = isset($_POST['title']) ? trim($_POST['title']) : '';
$author = isset($_POST['author']) ? trim($_POST['author']) : '';
$year = isset($_POST['year']) ? trim($_POST['year']) : '';

if (empty($id)) {
    http_response_code(400);
    echo json_encode([
        "success" => false,
        "error" => "Missing required field: id"
    ]);
    $conn->close();
    exit;
}

if (empty($title) || empty($author) || empty($year)) {
    http_response_code(400);
    echo json_encode([
        "success" => false,
        "error" => "Missing required fields: title, author, year"
    ]);
    $conn->close();
    exit;
}

$id = intval($id);
$year = intval($year);

// Check if the book exists
$check = $conn->prepare("SELECT id FROM books WHERE id = ?");
$check->bind_param("i", $id);
$check->execute();
$checkResult = $check->get_result();

if ($checkResult->num_rows === 0) {
    http_response_code(404);
    echo json_encode([
        "success" => false,
        "error" => "not found"
    ]);
    $check->close();
    $conn->close();
    exit;
}
$check->close();

// Prepare and execute update
$stmt = $conn->prepare("UPDATE books SET title = ?, author = ?, year = ? WHERE id = ?");
$stmt->bind_param("ssii", $title, $author, $year, $id);

if ($stmt->execute()) {
    echo json_encode([
        "success" => true
    ]);
} else {
    http_response_code(500);
    echo json_encode([
        "success" => false,
        "error" => "Failed to update book"
    ]);
}

$stmt->close();
$conn->close();
