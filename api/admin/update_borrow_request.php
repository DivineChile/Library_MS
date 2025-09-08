<?php
session_start();
require_once '../../includes/db.php';
header('Content-Type: application/json');
ini_set('error_log', __DIR__ . '../../my-php-error.log');


if (!isset($_SESSION['admin'])) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

$data = json_decode(file_get_contents('php://input'), true);
error_log(print_r($data, true));
$id     = $data['id'] ?? '';
$decision = $data['request_status'] ?? ''; // 'approved' or 'declined'

if (empty($id) || empty($decision)) {
    echo json_encode(['success' => false, 'message' => 'Missing ID or decision']);
    exit;
}

$allowed = ['approved', 'declined'];
if (!in_array($decision, $allowed)) {
    echo json_encode(['success' => false, 'message' => 'Invalid decision']);
    exit;
}

if ($decision === 'approved') {
    $borrow_date = date('Y-m-d');

    // Fetch original due_date from borrow request
    $stmt_get = $conn->prepare("SELECT due_date FROM borrowed_books WHERE id = ?");
    $stmt_get->bind_param("i", $id);
    $stmt_get->execute();
    $result = $stmt_get->get_result();
    $row = $result->fetch_assoc();
    $stmt_get->close();

    $due_date = $row && !empty($row['due_date']) 
        ? $row['due_date'] 
        : date('Y-m-d', strtotime('+14 days')); // fallback if missing

    $status = 'borrowed';

    $stmt = $conn->prepare("UPDATE borrowed_books 
                            SET request_status = ?, status = ?, borrow_date = ?, due_date = ? 
                            WHERE id = ?");
    $stmt->bind_param("ssssi", $decision, $status, $borrow_date, $due_date, $id);

} else { // declined
    $status = 'cancelled';

    $stmt = $conn->prepare("UPDATE borrowed_books 
                            SET request_status = ?, status = ? 
                            WHERE id = ?");
    $stmt->bind_param("ssi", $decision, $status, $id);
}

if ($stmt->execute()) {
    echo json_encode(['success' => true, 'message' => 'Request updated successfully']);
} else {
    echo json_encode(['success' => false, 'message' => 'Database error']);
}

$stmt->close();
$conn->close();
