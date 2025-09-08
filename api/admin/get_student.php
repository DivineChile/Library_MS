<?php
header('Content-Type: application/json');
require_once '../../includes/db.php'; // Adjust path to your DB connection
ini_set('error_log', __DIR__ . './my-php-error.log');


if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    echo json_encode(['success' => false, 'message' => 'Invalid student ID']);
    exit;
}

$id = (int) $_GET['id'];

try {
    $stmt = $conn->prepare("SELECT u.id, u.full_name, u.email, u.matric_no, u.created_at,
           COUNT(bb.id) AS borrowed_count
    FROM users u
    LEFT JOIN borrowed_books bb ON u.id = bb.user_id AND bb.return_date IS NULL
    WHERE u.id = ?
    GROUP BY u.id");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $student = $result->fetch_assoc();
    error_log('POST data: ' . print_r($student, true));
    if ($student) {
        echo json_encode(['success' => true, 'data' => $student]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Student not found']);
    }
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => 'Error fetching student: ' . $e->getMessage()]);
}
