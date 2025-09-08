<?php
session_start();
require_once '../../includes/db.php';

header('Content-Type: application/json');
// ini_set('error_log', __DIR__ . '../../my-php-error.log');
// error_log('POST data: ' . print_r($_POST, true));

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(["status" => "error", "message" => "Invalid request method."]);
    exit;
}

$borrow_id_raw = $_POST['borrow_id'] ?? null;

if ($borrow_id_raw === null || !is_numeric($borrow_id_raw) || intval($borrow_id_raw) <= 0) {
    echo json_encode(["status" => "error", "message" => "Invalid borrow ID." . " " . $borrow_id_raw]);
    exit;
}

$borrow_id = intval($borrow_id_raw);


// Get borrow record
$stmt = $conn->prepare("
    SELECT bb.*, b.quantity, b.title 
    FROM borrowed_books bb
    JOIN books b ON bb.book_id = b.id
    WHERE bb.id = ? AND bb.status = 'borrowed'
");
$stmt->bind_param("i", $borrow_id);
$stmt->execute();
$res = $stmt->get_result();

if ($res->num_rows === 0) {
    echo json_encode(["status" => "error", "message" => "Record not found or already returned."]);
    exit;
}

$borrow = $res->fetch_assoc();

// Calculate fine
$fine = 0;
$return_date = date('Y-m-d H:i:s');
if (strtotime($return_date) > strtotime($borrow['due_date'])) {
    $days_late = ceil((strtotime($return_date) - strtotime($borrow['due_date'])) / (60 * 60 * 24));
    $fine_per_day = 100; // Example: 100 currency units per day
    $fine = $days_late * $fine_per_day;
}

// Update borrowed_books
$update = $conn->prepare("
    UPDATE borrowed_books
    SET return_date = ?, status = 'returned'
    WHERE id = ?
");
$update->bind_param("si", $return_date, $borrow_id);
$update->execute();

// Increment book quantity
$book_update = $conn->prepare("
    UPDATE books
    SET quantity = quantity + 1
    WHERE id = ?
");
$book_update->bind_param("i", $borrow['book_id']);
$book_update->execute();

echo json_encode([
    "status" => "success",
    "message" => "Book returned successfully.",
    "book_title" => $borrow['title'],
    "fine" => $fine,
    "new_quantity" => $borrow['quantity'] + 1
]);
?>
