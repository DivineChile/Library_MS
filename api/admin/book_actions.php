<?php
session_start();
require_once '../../includes/db.php'; // This should set up $conn = new mysqli(...)

header('Content-Type: application/json');
ini_set('error_log', __DIR__ . '/../../my-php-error.log');
error_log('POST data: ' . print_r($_POST, true));

// Ensure admin is logged in
if (!isset($_SESSION['admin'])) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized access']);
    exit;
}

$action  = $_POST['action'] ?? '';
$book_id = $_POST['book_id'] ?? '';

// Validate action
if (!in_array($action, ['add', 'edit', 'delete'])) {
    echo json_encode(['success' => false, 'message' => 'Invalid action']);
    exit;
}

try {
    if ($action === 'add') {
        $title    = trim($_POST['title'] ?? '');
        $author   = trim($_POST['author'] ?? '');
        $isbn     = trim($_POST['isbn'] ?? '');
        $quantity = intval($_POST['quantity'] ?? 0);
        $category = trim($_POST['category'] ?? '');

        if (empty($title) || empty($author) || $quantity < 1) {
            echo json_encode(['success' => false, 'message' => 'Please fill all required fields']);
            exit;
        }

        $stmt = $conn->prepare(
            "INSERT INTO books (title, author, isbn, quantity, category, added_by) VALUES (?, ?, ?, ?, ?, ?)"
        );
        $stmt->bind_param("sssisi", $title, $author, $isbn, $quantity, $category, $admin_id);
        $stmt->execute();
        $stmt->close();

        echo json_encode(['success' => true, 'message' => 'Book added successfully']);
        exit;
    }

    if ($action === 'edit') {
        if (empty($book_id)) {
            echo json_encode(['success' => false, 'message' => 'Book ID missing']);
            exit;
        }

        $title    = trim($_POST['title'] ?? '');
        $author   = trim($_POST['author'] ?? '');
        $isbn     = trim($_POST['isbn'] ?? '');
        $quantity = intval($_POST['quantity'] ?? 0);
        $category = trim($_POST['category'] ?? '');

        if (empty($title) || empty($author) || $quantity < 1) {
            echo json_encode(['success' => false, 'message' => 'Please fill all required fields']);
            exit;
        }

      $stmt = $conn->prepare(
            "UPDATE books SET title=?, author=?, isbn=?, quantity=?, category=? WHERE id=?"
        );
        $stmt->bind_param("sssisi", $title, $author, $isbn, $quantity, $category, $book_id);
        $stmt->execute();
        $stmt->close();

        echo json_encode(['success' => true, 'message' => 'Book updated successfully']);
        exit;
    }

    if ($action === 'delete') {
        if (empty($book_id)) {
            echo json_encode(['success' => false, 'message' => 'Book ID missing']);
            exit;
        }

        $stmt = $conn->prepare("DELETE FROM books WHERE id = ?");
        $stmt->bind_param("i", $book_id);
        $stmt->execute();
        $stmt->close();

        echo json_encode(['success' => true, 'message' => 'Book deleted successfully']);
        exit;
    }

} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
    exit;
}
?>
