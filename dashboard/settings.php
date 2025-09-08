<?php
require_once '../includes/db.php';

$userId = $_SESSION['user_id'] ?? null;
if (!$userId) {
    header('Location: ../login.php');
    exit;
}

// Fetch user details
$stmt = $conn->prepare("SELECT full_name, email, department, school FROM users WHERE id = ?");
$stmt->bind_param("i", $userId);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();
$stmt->close();

$full_name = $user['full_name'] ?? '';
$email = $user['email'] ?? '';
$department = $user['department'] ?? '';
$school = $user['school'] ?? '';
?>

<main class="max-w-3xl mx-auto p-6">
  <h1 class="text-2xl font-bold mb-6 text-gray-800">Account Settings</h1>

  <form id="settings-form" method="POST" action="../api/user/update_account.php" class="space-y-6 bg-white p-6 rounded shadow">
    
    <div>
      <label class="block text-sm font-medium text-gray-700">Full Name</label>
      <input
        type="text"
        value="<?= htmlspecialchars($full_name) ?>"
        readonly
        class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2 bg-gray-100 cursor-not-allowed"
      >
    </div>

    <div>
      <label class="block text-sm font-medium text-gray-700">Faculty</label>
      <input
        type="text"
        value="<?= htmlspecialchars($school) ?>"
        readonly
        class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2 bg-gray-100 cursor-not-allowed"
      >
    </div>

    <div>
      <label class="block text-sm font-medium text-gray-700">Department</label>
      <input
        type="text"
        value="<?= htmlspecialchars($department) ?>"
        readonly
        class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2 bg-gray-100 cursor-not-allowed"
      >
    </div>

    <div>
      <label for="email" class="block text-sm font-medium text-gray-700">Email</label>
      <input
        type="email"
        id="email"
        name="email"
        value="<?= htmlspecialchars($email) ?>"
        required
        class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2 focus:ring-blue-500 focus:border-blue-500"
      >
    </div>

    <div>
      <label for="password" class="block text-sm font-medium text-gray-700">New Password</label>
      <input
        type="password"
        id="password"
        name="password"
        placeholder="Leave blank to keep current password"
        class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2 focus:ring-blue-500 focus:border-blue-500"
      >
    </div>

    <button
      type="submit"
      class="w-full bg-blue-600 text-white py-2 rounded-md hover:bg-blue-700 transition"
    >
      Save Changes
    </button>
  </form>
</main>
<script>
    document.getElementById('settings-form').addEventListener('submit', async function(e) {
  e.preventDefault();

  const form = e.target;
  const formData = new FormData(form);

  try {
    const response = await fetch('../api/user/update_account.php', {
      method: 'POST',
      body: formData,
    });
    const data = await response.json();

    if (data.success) {
      showToast(data.message || 'Account updated successfully!', 'success');
    } else {
      showToast(data.message || 'Failed to update account.', 'error');
    }
  } catch (err) {
    console.error(err);
    showToast('An error occurred. Please try again.', 'error');
  }
});

</script>

