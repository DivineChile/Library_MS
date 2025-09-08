<?php
// api/borrow_book.php
session_start();
header('Content-Type: application/json');

// --- Include DB ---
$dbPaths = [
    __DIR__ . '/../includes/db.php',
    __DIR__ . '/includes/db.php',
    __DIR__ . '/../../includes/db.php'
];
$included = false;
foreach ($dbPaths as $p) {
    if (file_exists($p)) {
        require_once $p;
        $included = true;
        break;
    }
}
if (!$included) {
    echo json_encode(['success' => false, 'message' => 'Database config not found.']);
    exit;
}

// --- Get logged in user ID ---
$userId = null;
if (isset($_SESSION['user_id'])) {
    $userId = intval($_SESSION['user_id']);
} elseif (isset($_SESSION['user']['id'])) {
    $userId = intval($_SESSION['user']['id']);
} elseif (isset($_SESSION['student_id'])) {
    $userId = intval($_SESSION['student_id']);
} elseif (isset($_SESSION['user']['student_id'])) {
    $userId = intval($_SESSION['user']['student_id']);
}

if (!$userId) {
    echo json_encode(['success' => false, 'message' => 'You must be logged in to borrow a book.']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request method.']);
    exit;
}

// --- Inputs ---
$bookId = isset($_POST['book_id']) ? intval($_POST['book_id']) : 0;
if ($bookId <= 0) {
    echo json_encode(['success' => false, 'message' => 'Invalid book id.']);
    exit;
}

// Compute due date
if (!empty($_POST['due_date'])) {
    $d = DateTime::createFromFormat('Y-m-d', $_POST['due_date']);
    if (!$d || $d->format('Y-m-d') !== $_POST['due_date']) {
        echo json_encode(['success' => false, 'message' => 'Invalid due date format.']);
        exit;
    }
    $dueDate = $_POST['due_date'];
} else {
    $days = isset($_POST['borrow_duration']) ? intval($_POST['borrow_duration']) :
           (isset($_POST['return_days']) ? intval($_POST['return_days']) : 7);
    if ($days <= 0) $days = 7;
    $dueDate = (new DateTime())->modify("+{$days} days")->format('Y-m-d');
}
$borrowDate = (new DateTime())->format('Y-m-d');

try {
    // 1) Check book exists and has quantity > 0
    $stmt = $conn->prepare("SELECT quantity FROM books WHERE id = ?");
    if (!$stmt) throw new Exception('Prepare failed: ' . $conn->error);
    $stmt->bind_param("i", $bookId);
    $stmt->execute();
    $res = $stmt->get_result();
    if ($res->num_rows === 0) {
        throw new Exception('Book not found.');
    }
    $bookRow = $res->fetch_assoc();
    $stmt->close();

    if (intval($bookRow['quantity']) <= 0) {
        throw new Exception('No copies available.');
    }

    // 2) Check if user already has pending or active borrow for this book
    $stmt = $conn->prepare("
        SELECT id FROM borrowed_books
        WHERE user_id = ? AND book_id = ? 
          AND status IN ('pending', 'borrowed')
        LIMIT 1
    ");
    if (!$stmt) throw new Exception('Prepare failed: ' . $conn->error);
    $stmt->bind_param("ii", $userId, $bookId);
    $stmt->execute();
    $res = $stmt->get_result();
    if ($res->num_rows > 0) {
        throw new Exception('You already have this book borrowed or pending approval.');
    }
    $stmt->close();

    // 3) Insert borrow request with pending status
    $stmt = $conn->prepare("
        INSERT INTO borrowed_books (user_id, book_id, borrow_date, due_date, status, request_status)
        VALUES (?, ?, ?, ?, 'pending', 'pending')
    ");
    if (!$stmt) throw new Exception('Prepare failed: ' . $conn->error);
    $stmt->bind_param("iiss", $userId, $bookId, $borrowDate, $dueDate);
    if (!$stmt->execute()) throw new Exception('Execute failed: ' . $stmt->error);
    $stmt->close();

    echo json_encode([
        'success' => true,
        'message' => 'Borrow request submitted. Awaiting admin approval.',
        'due_date' => $dueDate,
        'book_id' => $bookId
    ]);
    exit;

} catch (Exception $e) {
    error_log('borrow_book error: ' . $e->getMessage());
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
    exit;
}
