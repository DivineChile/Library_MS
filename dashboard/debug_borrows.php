<?php
// debug_borrows.php
session_start();
require_once '../includes/db.php'; // adjust path to your setup

header('Content-Type: application/json; charset=utf-8');

$userId = $_SESSION['user_id'] ?? $_SESSION['user']['id'] ?? $_SESSION['student_id'] ?? null;

if (!$userId) {
    echo json_encode([
        'ok' => false,
        'message' => 'No userId in session',
        'session_keys' => array_keys($_SESSION),
        'userId' => $userId
    ], JSON_PRETTY_PRINT);
    exit;
}

$info = ['ok' => true, 'userId' => $userId, 'counts' => [], 'rows' => []];

$checks = [
    'total' => "SELECT COUNT(*) AS c FROM borrowed_books WHERE user_id = ?",
    'status_borrowed' => "SELECT COUNT(*) AS c FROM borrowed_books WHERE user_id = ? AND LOWER(status) = 'borrowed'",
    'status_approved' => "SELECT COUNT(*) AS c FROM borrowed_books WHERE user_id = ? AND LOWER(status) = 'approved'",
    'request_approved' => "SELECT COUNT(*) AS c FROM borrowed_books WHERE user_id = ? AND LOWER(request_status) = 'approved'",
    'request_pending' => "SELECT COUNT(*) AS c FROM borrowed_books WHERE user_id = ? AND LOWER(request_status) = 'pending'",
    'due_within_7days' => "SELECT COUNT(*) AS c FROM borrowed_books WHERE user_id = ? AND (LOWER(status) = 'borrowed' OR LOWER(request_status) = 'approved') AND due_date <= DATE_ADD(CURDATE(), INTERVAL 7 DAY)",
    'overdue' => "SELECT COUNT(*) AS c FROM borrowed_books WHERE user_id = ? AND (LOWER(status) = 'borrowed' OR LOWER(request_status) = 'approved') AND due_date < CURDATE()"
];

foreach ($checks as $k => $sql) {
    if ($stmt = $conn->prepare($sql)) {
        $stmt->bind_param("i", $userId);
        $stmt->execute();
        $res = $stmt->get_result();
        $row = $res->fetch_assoc();
        $info['counts'][$k] = isset($row['c']) ? intval($row['c']) : $row;
        $stmt->close();
    } else {
        $info['counts'][$k] = "prepare_failed: " . $conn->error;
    }
}

// fetch sample rows
$sqlRows = "SELECT id,user_id,book_id,borrow_date,due_date,return_date,status,request_status FROM borrowed_books WHERE user_id = ? ORDER BY borrow_date DESC LIMIT 20";
if ($stmt = $conn->prepare($sqlRows)) {
    $stmt->bind_param("i", $userId);
    $stmt->execute();
    $res = $stmt->get_result();
    while ($r = $res->fetch_assoc()) {
        $info['rows'][] = $r;
    }
    $stmt->close();
} else {
    $info['rows_error'] = $conn->error;
}

echo json_encode($info, JSON_PRETTY_PRINT);
