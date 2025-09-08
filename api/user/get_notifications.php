<?php
include '../../includes/db.php';
session_start();
$user_id = $_SESSION['user_id'];
ini_set('error_log', __DIR__ . './my-php-error.log');

$query = "SELECT id, message, created_at FROM notifications WHERE user_id='$user_id' AND is_read=0 ORDER BY created_at DESC";
$result = mysqli_query($conn, $query);
if (!$result) {
    die(json_encode(["status" => "error", "message" => mysqli_error($conn)]));
    exit;
}

$notifications = [];

while ($row = mysqli_fetch_assoc($result)) {
    $notifications[] = $row;
    error_log('Notification Row: ' . print_r($row, true));
}

echo json_encode($notifications);
?>
