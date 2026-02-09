<?php

// Read All Books
// Method: GET
// Returns: All books in the database

header('Content-Type: application/json');

// Load database connection
require_once __DIR__ . '/../config.php';

$sql = "SELECT id, title, author, year FROM books ORDER BY id ASC";
$result = $conn->query($sql);

if (!$result) {
    http_response_code(500);
    echo json_encode([
        "success" => false,
        "error" => "Failed to retrieve books"
    ]);
    $conn->close();
    exit;
}

$books = [];
while ($row = $result->fetch_assoc()) {
    $row['id'] = (int) $row['id'];
    $row['year'] = (int) $row['year'];
    $books[] = $row;
}

echo json_encode([
    "success" => true,
    "data" => $books
]);

$conn->close();
