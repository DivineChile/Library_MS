<?php
header('Content-Type: application/json');
require_once '../../includes/db.php'; // <-- Adjust path to your DB connection

try {
    $stmt = $conn->prepare("SELECT u.id, u.full_name, u.email, u.created_at, u.matric_no, u.status,
           COUNT(bb.id) AS borrowed_count
    FROM users u
    LEFT JOIN borrowed_books bb ON u.id = bb.user_id
    GROUP BY u.id
    ORDER BY u.created_at DESC");
    $stmt->execute();
    $result = $stmt->get_result();
    $students = $result->fetch_all(MYSQLI_ASSOC);

    echo json_encode([
        'success' => true,
        'data' => $students
    ]);
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'message' => 'Error fetching students: ' . $e->getMessage()
    ]);
}
