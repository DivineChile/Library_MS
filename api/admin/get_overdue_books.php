<?php
header('Content-Type: application/json');
require_once '../../includes/db.php'; // adjust path if needed

try {
    $today = date('Y-m-d');

    $sql = "
        SELECT 
            bb.id,
            b.title AS book_title,
            u.full_name AS borrower_name,
            bb.borrow_date,
            bb.due_date,
            bb.return_date
        FROM borrowed_books bb
        INNER JOIN books b ON bb.book_id = b.id
        INNER JOIN users u ON bb.user_id = u.id
        WHERE bb.due_date < ? 
          AND (bb.return_date IS NULL OR bb.return_date = '')
          AND bb.request_status = 'approved'
        ORDER BY bb.due_date ASC
    ";

    $stmt = $conn->prepare($sql);

    if (!$stmt) {
        throw new Exception("SQL prepare failed: " . $conn->error);
    }

    $stmt->bind_param("s", $today);
    $stmt->execute();
    $result = $stmt->get_result();

    $overdue_books = [];
    while ($row = $result->fetch_assoc()) {
        // Calculate fine — example: $1 per day overdue
        $days_overdue = (new DateTime($today))->diff(new DateTime($row['due_date']))->days;
        $fine = $days_overdue * 1; 

        $overdue_books[] = [
            'id' => $row['id'],
            'book_title' => $row['book_title'],
            'borrower_name' => $row['borrower_name'],
            'borrow_date' => $row['borrow_date'],
            'due_date' => $row['due_date'],
            'fine' => $fine
        ];
    }

    echo json_encode($overdue_books);

} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Failed to fetch overdue books', 'details' => $e->getMessage()]);
}
