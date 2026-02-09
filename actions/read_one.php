<?php

// Read One Book
// Method: GET
// Params: id (query string)
// Returns: A single book by ID

header('Content-Type: application/json');

// Load database connection
require_once __DIR__ . '/../config.php';

// Validate input
if (!isset($_GET['id']) || empty($_GET['id'])) {
    http_response_code(400);
    echo json_encode([
        "success" => false,
        "error" => "Missing required parameter: id"
    ]);
    $conn->close();
    exit;
}

$id = intval($_GET['id']);

// Prepare and execute query
$stmt = $conn->prepare("SELECT id, title, author, year FROM books WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    http_response_code(404);
    echo json_encode([
        "success" => false,
        "error" => "not found"
    ]);
    $stmt->close();
    $conn->close();
    exit;
}

$book = $result->fetch_assoc();
$book['id'] = (int) $book['id'];
$book['year'] = (int) $book['year'];

echo json_encode([
    "success" => true,
    "data" => $book
]);

$stmt->close();
$conn->close();
