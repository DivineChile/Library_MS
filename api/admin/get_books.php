<?php
session_start();
require_once '../../includes/db.php';

// Ensure only logged-in admins can access
if (!isset($_SESSION['admin_id'])) {
    http_response_code(403);
    echo json_encode(["error" => "Unauthorized"]);
    exit;
}

// Fetch books from DB
$sql = "SELECT id, title, author, isbn, category, quantity, created_at 
        FROM books 
        ORDER BY created_at DESC";

$result = $conn->query($sql);
$books = [];

if ($result) {
    while ($row = $result->fetch_assoc()) {
        $books[] = $row;
    }
}

header('Content-Type: application/json');
echo json_encode($books);
