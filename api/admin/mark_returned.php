<?php
header('Content-Type: application/json');
require_once '../../includes/db.php';

$data = json_decode(file_get_contents('php://input'), true);
$id = $data['id'] ?? null;

if (!$id) {
    echo json_encode(['success' => false, 'message' => 'Missing borrow ID']);
    exit;
}

try {
    $today = date('Y-m-d');
    $sql = "UPDATE borrow_requests SET return_date = ? WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("si", $today, $id);

    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'message' => 'Book marked as returned']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to update record']);
    }

} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Server error', 'details' => $e->getMessage()]);
}
