<?php
// api/admin/export_reports.php
session_start();
require_once '../../includes/db.php'; // adjust path if needed

// Only allow admins
if (!isset($_SESSION['admin_id']) && !isset($_SESSION['admin'])) {
    header('HTTP/1.1 401 Unauthorized');
    echo 'Unauthorized';
    exit;
}

// Helper: validate Y-m-d
function valid_date($d) {
    $dt = DateTime::createFromFormat('Y-m-d', $d);
    return $dt && $dt->format('Y-m-d') === $d;
}

// Read date range from query params
$start = isset($_GET['start']) && valid_date($_GET['start']) ? $_GET['start'] : null;
$end   = isset($_GET['end']) && valid_date($_GET['end']) ? $_GET['end'] : null;

$today = new DateTime();
if (!$end) {
    $end = $today->format('Y-m-d');
}
if (!$start) {
    $start = (new DateTime('first day of this month'))->format('Y-m-d');
}

try {
    // Fetch records same as in get_reports.php
    $stmt = $conn->prepare("
        SELECT bb.id, bb.borrow_date, bb.due_date, bb.return_date, bb.status, bb.request_status,
               u.full_name AS student_name,
               b.title AS book_title
        FROM borrowed_books bb
        LEFT JOIN users u ON bb.user_id = u.id
        LEFT JOIN books b ON bb.book_id = b.id
        WHERE bb.borrow_date BETWEEN ? AND ?
        ORDER BY bb.borrow_date DESC
    ");
    $stmt->bind_param("ss", $start, $end);
    $stmt->execute();
    $res = $stmt->get_result();

    $records = [];
    while ($row = $res->fetch_assoc()) {
        $records[] = [
            'ID' => $row['id'],
            'Borrow Date' => $row['borrow_date'],
            'Due Date' => $row['due_date'],
            'Return Date' => $row['return_date'],
            'Status' => $row['status'],
            'Request Status' => $row['request_status'],
            'Student' => $row['student_name'],
            'Book' => $row['book_title'],
        ];
    }
    $stmt->close();

    // Output CSV headers
    $filename = "reports_{$start}_to_{$end}.csv";
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="' . $filename . '"');

    $output = fopen('php://output', 'w');

    // Output header row
    if (!empty($records)) {
        fputcsv($output, array_keys($records[0]));
    } else {
        fputcsv($output, ['No records found for this period.']);
        fclose($output);
        exit;
    }

    // Output data rows
    foreach ($records as $record) {
        fputcsv($output, $record);
    }

    fclose($output);
    exit;

} catch (Exception $e) {
    header('HTTP/1.1 500 Internal Server Error');
    echo 'Error exporting reports.';
    exit;
}
