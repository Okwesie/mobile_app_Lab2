<?php

// Delete a Book
// Method: POST
// Params: id
// Returns: Success status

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
$id = isset($_POST['id']) ? trim($_POST['id']) : '';

if (empty($id)) {
    http_response_code(400);
    echo json_encode([
        "success" => false,
        "error" => "Missing required field: id"
    ]);
    $conn->close();
    exit;
}

$id = intval($id);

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

// Prepare and execute delete
$stmt = $conn->prepare("DELETE FROM books WHERE id = ?");
$stmt->bind_param("i", $id);

if ($stmt->execute()) {
    echo json_encode([
        "success" => true
    ]);
} else {
    http_response_code(500);
    echo json_encode([
        "success" => false,
        "error" => "Failed to delete book"
    ]);
}

$stmt->close();
$conn->close();
