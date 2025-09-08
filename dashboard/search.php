<?php
include '../includes/db.php';

$search = isset($_GET['search']) ? mysqli_real_escape_string($conn, $_GET['search']) : '';

$query = "SELECT * FROM books WHERE quantity > 0";
if (!empty($search)) {
  $query .= " AND (title LIKE '%$search%' OR author LIKE '%$search%' OR category LIKE '%$search%')";
}
$result = mysqli_query($conn, $query);
?>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
  <h1 class="text-2xl font-bold text-slate-800 mb-6">Borrow a Book</h1>

  <!-- Search bar -->
  <div class="mb-6">
    <form method="GET" action="">
          <input type="hidden" name="page" value="borrow" />
      <input
        type="text"
        name="search"
        value="<?= htmlspecialchars($search) ?>"
        placeholder="Search by title, author or category..."
        class="w-full sm:w-1/2 px-4 py-2 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
      />
    </form>
  </div>

  <!-- Book listing -->
  <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
    <?php if (mysqli_num_rows($result) > 0): ?>
      <?php while ($book = mysqli_fetch_assoc($result)): ?>
        <div class="bg-white shadow rounded-lg p-4 flex flex-col justify-between">
          <div>
            <h2 class="text-lg font-semibold text-slate-800"><?= htmlspecialchars($book['title']) ?></h2>
            <p class="text-sm text-slate-500">by <?= htmlspecialchars($book['author']) ?></p>
            <p class="text-sm text-slate-400">Category: <?= htmlspecialchars($book['category']) ?></p>
            <p class="text-sm mt-2 text-green-600"><?= $book['quantity'] ?> copies available</p>
          </div>
          <form action="process_borrow.php" method="POST" class="mt-4">
            <input type="hidden" name="book_id" value="<?= $book['id'] ?>">
            <button
              type="submit"
              class="w-full bg-blue-600 hover:bg-blue-700 text-white py-2 rounded-lg text-sm font-medium transition"
            >
              Borrow
            </button>
          </form>
        </div>
      <?php endwhile; ?>
    <?php else: ?>
      <div class="col-span-full text-center py-10 text-slate-600 text-lg">
        No books match your search or are currently available.
      </div>
    <?php endif; ?>
  </div>
</div>
