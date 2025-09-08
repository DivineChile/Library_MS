<?php
// api/admin/get_reports.php
session_start();
header('Content-Type: application/json');

require_once '../../includes/db.php'; // adjust path if needed

// Only allow admins
if (!isset($_SESSION['admin_id']) && !isset($_SESSION['admin'])) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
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
    // default to first day of current month
    $start = (new DateTime('first day of this month'))->format('Y-m-d');
}

// We'll use inclusive range: borrow_date BETWEEN start AND end
try {
    // KPI 1: Books Borrowed in range (count of borrow records that have a borrow_date in range and status = 'borrowed')
    $stmt = $conn->prepare("
        SELECT COUNT(*) AS cnt
        FROM borrowed_books
        WHERE borrow_date BETWEEN ? AND ?
          AND status = 'borrowed'
    ");
    $stmt->bind_param("ss", $start, $end);
    $stmt->execute();
    $res = $stmt->get_result();
    $borrowedInRange = intval($res->fetch_assoc()['cnt'] ?? 0);
    $stmt->close();

    // KPI 2: Active students (count users) — if you have an active/inactive column use that, otherwise total users
    // Try to detect a "status" column in users table (best-effort)
    $has_status_col = false;
    $cols = $conn->query("SHOW COLUMNS FROM users LIKE 'status'");
    if ($cols && $cols->num_rows > 0) $has_status_col = true;

    if ($has_status_col) {
        $stmt = $conn->prepare("SELECT COUNT(*) AS cnt FROM users WHERE status = 'active'");
        $stmt->execute();
        $res = $stmt->get_result();
        $activeStudents = intval($res->fetch_assoc()['cnt'] ?? 0);
        $stmt->close();
    } else {
        // fallback: total users
        $stmt = $conn->prepare("SELECT COUNT(*) AS cnt FROM users");
        $stmt->execute();
        $res = $stmt->get_result();
        $activeStudents = intval($res->fetch_assoc()['cnt'] ?? 0);
        $stmt->close();
    }

    // KPI 3: Overdue books (currently borrowed and due_date < today)
    $todayStr = $today->format('Y-m-d');
    $stmt = $conn->prepare("
        SELECT COUNT(*) AS cnt
        FROM borrowed_books
        WHERE status = 'borrowed' AND due_date < ?
    ");
    $stmt->bind_param("s", $todayStr);
    $stmt->execute();
    $res = $stmt->get_result();
    $overdueCount = intval($res->fetch_assoc()['cnt'] ?? 0);
    $stmt->close();

    // KPI 4: New registrations in range (users.created_at between start and end)
    // Assume users.created_at exists (adjust if column name differs)
    $created_col = 'created_at';
    // If created_at doesn't exist, check for 'created' or 'registered_at'
    $cols = $conn->query("SHOW COLUMNS FROM users");
    $cols_arr = [];
    while ($c = $cols->fetch_assoc()) $cols_arr[] = $c['Field'];
    if (!in_array($created_col, $cols_arr)) {
        if (in_array('created', $cols_arr)) $created_col = 'created';
        elseif (in_array('registered_at', $cols_arr)) $created_col = 'registered_at';
        else $created_col = $cols_arr[0]; // fallback, might be wrong
    }
    $stmt = $conn->prepare("
        SELECT COUNT(*) AS cnt
        FROM users
        WHERE DATE($created_col) BETWEEN ? AND ?
    ");
    $stmt->bind_param("ss", $start, $end);
    $stmt->execute();
    $res = $stmt->get_result();
    $newUsers = intval($res->fetch_assoc()['cnt'] ?? 0);
    $stmt->close();

    // Records list: borrowing activity in range (use borrow_date)
    $stmt = $conn->prepare("
        SELECT bb.id, bb.borrow_date, bb.due_date, bb.return_date, bb.status, bb.request_status,
               u.full_name AS student_name,
               b.title AS book_title
        FROM borrowed_books bb
        LEFT JOIN users u ON bb.user_id = u.id
        LEFT JOIN books b ON bb.book_id = b.id
        WHERE bb.borrow_date BETWEEN ? AND ?
        ORDER BY bb.borrow_date DESC
        LIMIT 1000
    ");
    $stmt->bind_param("ss", $start, $end);
    $stmt->execute();
    $res = $stmt->get_result();

    $records = [];
    while ($row = $res->fetch_assoc()) {
        $records[] = [
            'id' => intval($row['id']),
            'date' => $row['borrow_date'],
            'student' => $row['student_name'] ?? '—',
            'book' => $row['book_title'] ?? '—',
            'status' => $row['status'] ?? '',
            'request_status' => $row['request_status'] ?? '',
            'due_date' => $row['due_date'] ?? null,
            'return_date' => $row['return_date'] ?? null,
        ];
    }
    $stmt->close();

    // Build response
    $response = [
        'success' => true,
        'kpis' => [
            'borrowed' => $borrowedInRange,
            'active_students' => $activeStudents,
            'overdue' => $overdueCount,
            'new_users' => $newUsers,
            'range' => ['start' => $start, 'end' => $end],
        ],
        'records' => $records
    ];

    echo json_encode($response, JSON_UNESCAPED_UNICODE);
    exit;

} catch (Exception $e) {
    error_log('get_reports error: ' . $e->getMessage());
    echo json_encode(['success' => false, 'message' => 'Server error']);
    exit;
}
