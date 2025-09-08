<?php
header('Content-Type: application/json');
require_once '../../includes/db.php'; // adjust path

try {
    $status = isset($_GET['status']) ? $_GET['status'] : null;

    if ($status) {
        $stmt = $conn->prepare("SELECT bb.id, bb.user_id, u.full_name, b.title, bb.borrow_date, bb.due_date, bb.return_date, bb.status
                                FROM borrowed_books bb
                                JOIN users u ON bb.user_id = u.id
                                JOIN books b ON bb.book_id = b.id
                                WHERE bb.status = ?
                                ORDER BY bb.borrow_date DESC");
        $stmt->bind_param("s", $status);
    } else {
        $stmt = $conn->prepare("SELECT bb.id, bb.user_id, u.full_name, b.title, bb.borrow_date, bb.due_date, bb.return_date, bb.status
                                FROM borrowed_books bb
                                JOIN users u ON bb.user_id = u.id
                                JOIN books b ON bb.book_id = b.id
                                ORDER BY bb.borrow_date DESC");
    }

    $stmt->execute();
    $result = $stmt->get_result();

    $borrowedBooks = [];
    while ($row = $result->fetch_assoc()) {
        $borrowedBooks[] = $row;
    }

    echo json_encode($borrowedBooks);
} catch (Exception $e) {
    echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
}
