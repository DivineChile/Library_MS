<?php
include '../includes/db.php';

$userId = $_SESSION['user_id'] ?? null;
if (!$userId) {
    header("Location: ../login.php");
    exit();
}

// Fetch borrowed books for this user where status is 'borrowed'
$query = "
    SELECT bb.id AS borrow_id, b.title, b.author, b.category, bb.borrow_date, bb.due_date, bb.return_date,
           u.full_name, u.matric_no
    FROM borrowed_books bb
    JOIN books b ON bb.book_id = b.id
    JOIN users u ON bb.user_id = u.id
    WHERE bb.user_id = ? AND bb.status = 'borrowed'
";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $userId);
$stmt->execute();
$result = $stmt->get_result();
?>

<!-- Main container -->
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <h1 class="text-2xl font-bold text-slate-800 mb-6">Return a Book</h1>

    <?php if ($result->num_rows > 0): ?>
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
            <?php while ($row = $result->fetch_assoc()): ?>
                <?php
                    // Calculate fine if overdue
                    $fine = 0;
                    $today = new DateTime();
                    $dueDate = new DateTime($row['due_date']);
                    if ($today > $dueDate) {
                        $daysLate = $today->diff($dueDate)->days;
                        $fine = $daysLate * 100; // Example: ₦100 per day late
                    }
                ?>
                <div class="bg-white shadow rounded-lg p-4 flex flex-col justify-between">
                    <div>
                        <h2 class="text-lg font-semibold text-slate-800"><?= htmlspecialchars($row['title']) ?></h2>
                        <p class="text-sm text-slate-500">by <?= htmlspecialchars($row['author']) ?></p>
                        <p class="text-sm text-slate-400">Category: <?= htmlspecialchars($row['category']) ?></p>
                        <p class="text-sm mt-2 text-slate-600">Borrowed: <?= htmlspecialchars($row['borrow_date']) ?></p>
                        <p class="text-sm text-slate-600">Due: <?= htmlspecialchars($row['due_date']) ?></p>
                        <?php if ($fine > 0): ?>
                            <p class="text-sm text-red-600 font-medium">Fine: ₦<?= number_format($fine) ?></p>
                        <?php endif; ?>
                    </div>
                   
                    <!-- Trigger Return Modal -->
                    <button
                        onclick="openReturnModal(
                            '<?= $row['borrow_id'] ?>',
                            '<?= htmlspecialchars($row['full_name'], ENT_QUOTES) ?>',
                            '<?= htmlspecialchars($row['matric_no'], ENT_QUOTES) ?>',
                            '<?= htmlspecialchars($row['borrow_date'], ENT_QUOTES) ?>',
                            '<?= htmlspecialchars($row['due_date'], ENT_QUOTES) ?>',
                            '<?= $fine ?>'
                        )"
                        class="mt-4 w-full bg-blue-600 hover:bg-blue-700 text-white py-2 rounded-lg text-sm font-medium transition"
                    >
                        Return
                    </button>
                </div>
            <?php endwhile; ?>
        </div>
    <?php else: ?>
        <div class="text-left py-10 text-slate-600 text-lg">
            You have no borrowed books to return.
        </div>
    <?php endif; ?>
</div>

<!-- Include Return Modal Partial -->
<?php include '../includes/return_modal.php'; ?>

<!-- JS -->
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const returnForm = document.getElementById('return-form');

        if (returnForm) {
            returnForm.addEventListener('submit', async (e) => {
                e.preventDefault();
                console.log("Borrow ID:", document.getElementById('return-borrow-id').value);

                const formData = new FormData(returnForm);

                try {
                    const res = await fetch('../api/user/return_book.php', {
                        method: 'POST',
                        body: formData
                    });

                    const data = await res.json();

                    if (data.success) {
                        // Show toast
                        showToast(data.message || 'Book returned successfully!', data.status || 'success');

                        // Remove returned book card from grid
                        const borrowId = formData.get('borrow_id');
                        const card = document.querySelector(`[data-borrow-id="${borrowId}"]`);
                        if (card) card.remove();

                        // Close modal
                        closeReturnModal();
                    } else {
                        showToast(data.message || 'Failed to return book.', 'error');
                    }
                } catch (err) {
                    console.error(err);
                    showToast('An error occurred. Please try again.', 'error');
                }
            });
        }
    });
</script>
