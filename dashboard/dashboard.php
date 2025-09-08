<?php

require_once '../includes/db.php';
ini_set('error_log', __DIR__ . '../../my-php-error.log');

// Fetch user info
$stmt = $conn->prepare("SELECT full_name, matric_no, school, department FROM users WHERE id = ?");
$stmt->bind_param("i", $userId);
$stmt->execute();
$userResult = $stmt->get_result();
$user = $userResult->fetch_assoc();
$stmt->close();

$full_name = $_SESSION['user_name'] ?? 'Student Name';
$userId = $_SESSION['user_id'] ?? 0;
$matric_no = $_SESSION['matric_no'] ?? 'MAT00000';
$school = $_SESSION['school'] ?? 'School of Applied Sciences';
$department = $_SESSION['department'] ?? 'Computer Science';

// Fetch Books Borrowed count
// Books currently borrowed (approved + not returned yet)
$stmt = $conn->prepare("
    SELECT COUNT(*) AS borrowed_count
    FROM borrowed_books
    WHERE user_id = ?
      AND status = 'borrowed'
      AND request_status = 'approved'
");

if (!$stmt) {
    die("Prepare failed: " . $conn->error);
}

$stmt->bind_param("i", $userId);

if (!$stmt->execute()) {
    die("Execute failed: " . $stmt->error);
}

$result = $stmt->get_result();
$borrowedCount = 0;

if ($result && $row = $result->fetch_assoc()) {
  $borrowedCount = (int)$row['borrowed_count'];
}

$stmt->close();

// Fetch Books Due count (due within 7 days or overdue)
$stmt = $conn->prepare("
    SELECT COUNT(*) AS due_count
    FROM borrowed_books
    WHERE user_id = ?
      AND request_status = 'approved'
      AND status = 'borrowed'
      AND due_date <= DATE_ADD(CURDATE(), INTERVAL 7 DAY)
");
$stmt->bind_param("i", $userId);
$stmt->execute();
$result = $stmt->get_result();
$dueCount = $result->fetch_assoc()['due_count'] ?? 0;
$stmt->close();


// Calculate outstanding fines for overdue books
$finePerDay = 100; // adjust as needed
$stmt = $conn->prepare("
    SELECT SUM(
        GREATEST(DATEDIFF(CURDATE(), due_date), 0) * ?
    ) AS total_fines
    FROM borrowed_books
    WHERE user_id = ?
      AND request_status = 'approved'
      AND status = 'borrowed'
      AND due_date < CURDATE()
");
$stmt->bind_param("ii", $finePerDay, $userId);
$stmt->execute();
$result = $stmt->get_result();
$outstandingFines = $result->fetch_assoc()['total_fines'] ?? 0;
$stmt->close();

?>

<main class="flex-1 p-6">
  <h2 class="text-2xl font-semibold text-gray-800 mb-6">Welcome, <?= htmlspecialchars($full_name) ?> 👋</h2>

  <!-- Academic Info -->
  <section class="grid sm:grid-cols-2 gap-6 mb-6">
    <div class="bg-white p-4 rounded shadow">
      <p class="text-sm text-gray-500">Full Name</p>
      <h3 class="text-lg font-medium text-gray-800"><?= htmlspecialchars($full_name) ?></h3>
    </div>

    <div class="bg-white p-4 rounded shadow">
      <p class="text-sm text-gray-500">Matriculation Number</p>
      <h3 class="text-lg font-medium text-gray-800"><?= htmlspecialchars($matric_no) ?></h3>
    </div>

    <div class="bg-white p-4 rounded shadow">
      <p class="text-sm text-gray-500">School / Faculty</p>
      <h3 class="text-lg font-medium text-gray-800"><?= htmlspecialchars($school) ?></h3>
    </div>

    <div class="bg-white p-4 rounded shadow">
      <p class="text-sm text-gray-500">Department</p>
      <h3 class="text-lg font-medium text-gray-800"><?= htmlspecialchars($department) ?></h3>
    </div>
  </section>

  <!-- Dashboard Cards -->
  <section class="grid sm:grid-cols-3 gap-6">
    <div class="bg-blue-100 p-5 rounded shadow hover:bg-blue-200 transition">
      <h4 class="text-sm text-gray-600">Books Borrowed</h4>
      <p class="text-2xl font-bold text-blue-800"><?= $borrowedCount ?></p>
    </div>
    <div class="bg-yellow-100 p-5 rounded shadow hover:bg-yellow-200 transition">
      <h4 class="text-sm text-gray-600">Books Due</h4>
      <p class="text-2xl font-bold text-yellow-800"><?= $dueCount ?></p>
    </div>
    <div class="bg-red-100 p-5 rounded shadow hover:bg-red-200 transition">
      <h4 class="text-sm text-gray-600">Outstanding Fines</h4>
      <p class="text-2xl font-bold text-red-800">₦<?= number_format($outstandingFines) ?></p>
    </div>
  </section>
</main>

<script>
async function fetchNotifications() {
    const req = await fetch('../api/user/get_notifications.php');
    const data = await req.json();
    console.log(data);
    if (data.length > 0) {
        data.forEach(n => showToast(n.message, "warning"));
        fetch('../api/user/mark_notifications_read.php'); // Mark as read
    }
}

// Poll every 10 seconds
setInterval(fetchNotifications, 10000);
fetchNotifications();
</script>