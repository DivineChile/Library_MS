<?php
include '../includes/db.php';

$userId = $_SESSION['user_id'] ?? $_SESSION['user']['id'] ?? $_SESSION['student_id'] ?? $_SESSION['user']['student_id'] ?? null;
$search = isset($_GET['search']) ? mysqli_real_escape_string($conn, $_GET['search']) : '';

$query = "SELECT * FROM books WHERE quantity > 0";
if (!empty($search)) {
  $query .= " AND (title LIKE '%$search%' OR author LIKE '%$search%' OR category LIKE '%$search%')";
}
$result = mysqli_query($conn, $query);

// Fetch user borrow requests
$borrowRequests = [];
if ($userId) {
    $reqQuery = "
        SELECT bb.id, b.title, b.author, bb.borrow_date, bb.due_date, bb.status
        FROM borrowed_books bb
        JOIN books b ON bb.book_id = b.id
        WHERE bb.user_id = ?
        ORDER BY bb.borrow_date DESC
    ";
    $stmt = $conn->prepare($reqQuery);
    $stmt->bind_param("i", $userId);
    $stmt->execute();
    $borrowRequests = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    $stmt->close();
}
?>

<!-- Main container -->
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
  <h1 class="text-2xl font-bold text-slate-800 mb-6">Borrow a Book</h1>

  <!-- Search Bar -->
  <form method="GET" class="mb-6">
    <input type="hidden" name="page" value="borrow" />
    <div class="flex flex-col sm:flex-row sm:items-center gap-2">
      <input
        type="text"
        name="search"
        value="<?= htmlspecialchars($search) ?>"
        placeholder="Search by title, author or category..."
        class="w-full sm:w-1/2 px-4 py-2 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
      />
      <button
        type="submit"
        class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition-colors"
      >
        Search
      </button>
    </div>
  </form>

  <!-- Book Listing -->
  <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6 mb-10">
    <?php if (mysqli_num_rows($result) > 0): ?>
      <?php while ($book = mysqli_fetch_assoc($result)): ?>
        <div class="bg-white shadow rounded-lg p-4 flex flex-col justify-between">
          <div>
            <h2 class="text-lg font-semibold text-slate-800"><?= htmlspecialchars($book['title']) ?></h2>
            <p class="text-sm text-slate-500">by <?= htmlspecialchars($book['author']) ?></p>
            <p class="text-sm text-slate-400">Category: <?= htmlspecialchars($book['category']) ?></p>
            <p class="text-sm mt-2 text-green-600"> <span id="book-qty-<?= $book['id'] ?>"><?= $book['quantity'] ?></span> copies available</p>
          </div>
          <button
            onclick="openBorrowModal('<?= $book['id'] ?>')"
            class="mt-4 w-full bg-blue-600 hover:bg-blue-700 text-white py-2 rounded-lg text-sm font-medium transition"
          >
            Borrow
          </button>
        </div>
      <?php endwhile; ?>
    <?php else: ?>
      <div class="col-span-full text-center py-10 text-slate-600 text-lg">
        No books <?= $search ? "matching '$search'" : '' ?> are currently available for borrowing.
      </div>
    <?php endif; ?>
  </div>

  <!-- Borrow Requests Table -->
  <?php if ($userId && !empty($borrowRequests)): ?>
    <h2 class="text-xl font-semibold text-slate-800 mb-4">My Borrow Requests</h2>
    <div id="borrowRequestsContainer">
      <?php
        // Keep your existing table code here
        // OR include the get_borrow_requests.php file directly
        include '../includes/get_borrow_requests.php';
      ?>
    </div>
  <?php endif; ?>
</div>

<!-- Borrow Modal -->
<?php include '../includes/modal.php'; ?>
