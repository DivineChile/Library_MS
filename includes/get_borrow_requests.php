<?php
include 'db.php';

$userId = $_SESSION['user_id'] ?? $_SESSION['user']['id'] ?? $_SESSION['student_id'] ?? $_SESSION['user']['student_id'] ?? null;

if (!$userId) {
    exit('No user logged in.');
}

$query = "
    SELECT bb.id, b.title, b.author, bb.borrow_date, bb.due_date, bb.status
    FROM borrowed_books bb
    JOIN books b ON bb.book_id = b.id
    WHERE bb.user_id = ?
    ORDER BY bb.borrow_date DESC
";

$stmt = $conn->prepare($query);
$stmt->bind_param("i", $userId);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    echo '<p class="text-slate-500">You have not made any borrow requests yet.</p>';
    exit;
}

?>
<div class="overflow-x-auto bg-white shadow rounded-lg">
  <table class="min-w-full divide-y divide-slate-200">
    <thead class="bg-slate-50">
      <tr>
        <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase tracking-wider">Book</th>
        <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase tracking-wider">Author</th>
        <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase tracking-wider">Borrow Date</th>
        <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase tracking-wider">Due Date</th>
        <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase tracking-wider">Status</th>
      </tr>
    </thead>
    <tbody class="bg-white divide-y divide-slate-200">
      <?php while ($req = $result->fetch_assoc()): ?>
        <?php
          $statusColors = [
              'pending' => 'bg-yellow-100 text-yellow-800',
              'approved' => 'bg-green-100 text-green-800',
              'declined' => 'bg-red-100 text-red-800',
              'borrowed' => 'bg-blue-100 text-blue-800',
          ];
          $colorClass = $statusColors[strtolower($req['status'])] ?? 'bg-slate-100 text-slate-800';
        ?>
        <tr>
          <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-800"><?= htmlspecialchars($req['title']) ?></td>
          <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-500"><?= htmlspecialchars($req['author']) ?></td>
          <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-500"><?= htmlspecialchars($req['borrow_date']) ?></td>
          <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-500"><?= htmlspecialchars($req['due_date']) ?></td>
          <td class="px-6 py-4 whitespace-nowrap">
            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full <?= $colorClass ?>">
              <?= ucfirst($req['status']) ?>
            </span>
          </td>
        </tr>
      <?php endwhile; ?>
    </tbody>
  </table>
</div>
