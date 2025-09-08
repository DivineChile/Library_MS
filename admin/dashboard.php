<?php
require_once '../includes/db.php';

// Ensure admin is logged in
if (!isset($_SESSION['admin_id'])) {
    header("Location: ./login.php");
    exit;
}

$adminName = $_SESSION['admin_name'] ?? 'Admin';

// Fetch total books
$totalBooks = $conn->query("SELECT COUNT(*) AS count FROM books")->fetch_assoc()['count'] ?? 0;

// Fetch total users
$totalUsers = $conn->query("SELECT COUNT(*) AS count FROM users")->fetch_assoc()['count'] ?? 0;

// Fetch borrowed books count
$borrowedBooks = $conn->query("SELECT COUNT(*) AS count FROM borrowed_books WHERE status = 'borrowed'")->fetch_assoc()['count'] ?? 0;

// Fetch overdue books count
$overdueBooks = $conn->query("SELECT COUNT(*) AS count FROM borrowed_books WHERE status = 'borrowed' AND due_date < CURDATE()")->fetch_assoc()['count'] ?? 0;

// Fetch recent activity (last 5)
$recentActivity = $conn->query("
    SELECT bb.id, u.full_name, b.title, bb.status, bb.borrow_date, bb.due_date
    FROM borrowed_books bb
    JOIN users u ON bb.user_id = u.id
    JOIN books b ON bb.book_id = b.id
    ORDER BY bb.borrow_date DESC
    LIMIT 5
");
?>

<main class="flex-1 p-6 bg-gray-50 min-h-screen">
    <h2 class="text-2xl font-semibold text-gray-800 mb-6">Welcome back, <?= htmlspecialchars($adminName) ?> 👋</h2>

    <!-- Dashboard Stats -->
    <section class="grid sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-10">
        <div class="bg-white p-5 rounded shadow hover:shadow-lg transition">
            <h4 class="text-sm text-gray-500">Total Books</h4>
            <p class="text-3xl font-bold text-blue-600"><?= $totalBooks ?></p>
        </div>
        <div class="bg-white p-5 rounded shadow hover:shadow-lg transition">
            <h4 class="text-sm text-gray-500">Total Students</h4>
            <p class="text-3xl font-bold text-green-600"><?= $totalUsers ?></p>
        </div>
        <div class="bg-white p-5 rounded shadow hover:shadow-lg transition">
            <h4 class="text-sm text-gray-500">Borrowed Books</h4>
            <p class="text-3xl font-bold text-yellow-600"><?= $borrowedBooks ?></p>
        </div>
        <div class="bg-white p-5 rounded shadow hover:shadow-lg transition">
            <h4 class="text-sm text-gray-500">Overdue Books</h4>
            <p class="text-3xl font-bold text-red-600"><?= $overdueBooks ?></p>
        </div>
    </section>

    <!-- Quick Actions -->
    <section class="mb-10">
        <h3 class="text-lg font-semibold text-gray-800 mb-4">Quick Actions</h3>
        <div class="flex flex-wrap gap-4">
            <a href="index.php?page=manage_books" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">Add New Book</a>
            <a href="index.php?page=manage_students" class="px-4 py-2 bg-green-600 text-white rounded hover:bg-green-700">Manage Users</a>
            <a href="index.php?page=borrowed_books" class="px-4 py-2 bg-yellow-500 text-white rounded hover:bg-yellow-600">View Borrowed Books</a>
            <a href="index.php?page=overdue_books" class="px-4 py-2 bg-red-600 text-white rounded hover:bg-red-700">View Overdue Books</a>
        </div>
    </section>

    <!-- Recent Activity -->
    <section>
        <h3 class="text-lg font-semibold text-gray-800 mb-4">Recent Activity</h3>
        <div class="overflow-x-auto bg-white rounded shadow">
            <table class="min-w-full text-sm text-left">
                <thead class="bg-gray-100 text-gray-600 uppercase text-xs">
                    <tr>
                        <th class="px-4 py-3">Student</th>
                        <th class="px-4 py-3">Book</th>
                        <th class="px-4 py-3">Status</th>
                        <th class="px-4 py-3">Borrowed</th>
                        <th class="px-4 py-3">Due</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    <?php while ($row = $recentActivity->fetch_assoc()): ?>
                        <tr>
                            <td class="px-4 py-3"><?= htmlspecialchars($row['full_name']) ?></td>
                            <td class="px-4 py-3"><?= htmlspecialchars($row['title']) ?></td>
                            <td class="px-4 py-3">
                                <span class="px-2 py-1 rounded text-white <?= $row['status'] === 'borrowed' ? 'bg-yellow-500' : 'bg-green-500' ?>">
                                    <?= ucfirst($row['status']) ?>
                                </span>
                            </td>
                            <td class="px-4 py-3"><?= date('M d, Y', strtotime($row['borrow_date'])) ?></td>
                            <td class="px-4 py-3"><?= date('M d, Y', strtotime($row['due_date'])) ?></td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </section>
</main>


