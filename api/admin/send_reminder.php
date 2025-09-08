<?php
include '../../includes/db.php';
session_start();
ini_set('error_log', __DIR__ . './my-php-error.log');
$user_id = $_SESSION['user_id'];
if (!$user_id) {
    die(json_encode(['success' => false, 'message' => 'User not logged in']));
}

// CONFIG: How often to send reminders (in days)
$reminder_interval = 3;

// Get overdue books
$query = "
     SELECT bb.id, bb.user_id, b.title, bb.due_date
    FROM borrowed_books bb
    JOIN books b ON bb.book_id = b.id
    WHERE bb.due_date < NOW() 
      AND bb.status = 'borrowed'
";
$result = mysqli_query($conn, $query);

if (!$result) {
    die(json_encode(['success' => false, 'message' => mysqli_error($conn)]));
}

$notifications = [];

while ($row = mysqli_fetch_assoc($result)) {
    $book_id = $row['id'];
    $book_title = $row['title'];
    $due_date = $row['due_date'];

    // Check latest notification for this book
    $check_sql = "
        SELECT created_at
        FROM notifications
        WHERE user_id = '$user_id'
          AND message LIKE CONCAT('%', ?, '%overdue%')
        ORDER BY created_at DESC
        LIMIT 1
    ";
    $stmt = mysqli_prepare($conn, $check_sql);
    mysqli_stmt_bind_param($stmt, 's', $book_title);
    mysqli_stmt_execute($stmt);
    $check_result = mysqli_stmt_get_result($stmt);
    
    $send_notification = true;

    if ($check_result && mysqli_num_rows($check_result) > 0) {
        $last_notif = mysqli_fetch_assoc($check_result);
        $last_date = strtotime($last_notif['created_at']);
        

        // If it's been >= reminder_interval days since last notification, send again
        if (time() - $last_date >= ($reminder_interval * 86400)) {
            $send_notification = true;
        }
       
    } else {
        // No previous notification, send first one
        $send_notification = true;
    }
    
    if ($send_notification) {
        $message = "The book '{$book_title}' is overdue since {$due_date}. Please return it as soon as possible.";
        $notifications[] = "('$user_id', '" . mysqli_real_escape_string($conn, $message) . "', 0, NOW())";
    }
}

    error_log('Notifications: ' . print_r($notifications, true));

if (!empty($notifications)) {
    $insert_sql = "
        INSERT INTO notifications (user_id, message, is_read, created_at)
        VALUES " . implode(", ", $notifications);

    if (mysqli_query($conn, $insert_sql)) {
        echo json_encode(['success' => true, 'message' => 'Overdue notifications sent']);
    } else {
        echo json_encode(['success' => false, 'message' => mysqli_error($conn)]);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'No new overdue notifications to send']);
}
?>


