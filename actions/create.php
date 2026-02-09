<?php

// Create a Book
// Method: POST
// Params: title, author, year
// Returns: The new book's ID

header('Content-Type: application/json');

// Only allow POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode([
        "success" => false,
        "error" => "Method not allowed. Use POST."
    ]);
    exit;
}

// Load database connection
require_once __DIR__ . '/../config.php';

// Validate input
$title = isset($_POST['title']) ? trim($_POST['title']) : '';
$author = isset($_POST['author']) ? trim($_POST['author']) : '';
$year = isset($_POST['year']) ? trim($_POST['year']) : '';

if (empty($title) || empty($author) || empty($year)) {
    http_response_code(400);
    echo json_encode([
        "success" => false,
        "error" => "Missing required fields: title, author, year"
    ]);
    $conn->close();
    exit;
}

$year = intval($year);

// Prepare and execute insert
$stmt = $conn->prepare("INSERT INTO books (title, author, year) VALUES (?, ?, ?)");
$stmt->bind_param("ssi", $title, $author, $year);

if ($stmt->execute()) {
    $newId = $conn->insert_id;
    echo json_encode([
        "success" => true,
        "data" => ["id" => $newId]
    ]);
} else {
    http_response_code(500);
    echo json_encode([
        "success" => false,
        "error" => "Failed to create book"
    ]);
}

$stmt->close();
$conn->close();
