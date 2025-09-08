<?php
// admin_reset_password.php
session_start();
if (isset($_SESSION['admin_id'])) {
    header('Location: index.php?page=dashboard');
    exit();
}
?>

<!doctype html>
<html>
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Admin Password Reset - Library Management System</title>
  <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="min-h-screen bg-gradient-to-br from-blue-300 via-indigo-400 to-blue-600 flex items-center justify-center">

  <div class="bg-white p-8 rounded-3xl shadow-xl w-full max-w-md">
    <h2 class="text-3xl font-extrabold mb-8 text-center text-blue-900">Reset Password</h2>

    <form id="adminResetForm" novalidate action="../api/auth/admin_reset_password.php" method="POST" class="space-y-6">
      <div>
        <label class="block text-sm font-semibold text-blue-700">Current Password</label>
        <input
          type="password"
          name="current_password"
          required
          placeholder="••••••••"
          class="w-full px-5 py-3 border border-blue-300 rounded-xl focus:ring-3 focus:ring-blue-400 focus:outline-none transition"
        />
      </div>

      <div>
        <label class="block text-sm font-semibold text-blue-700">New Password</label>
        <input
          type="password"
          name="new_password"
          required
          placeholder="••••••••"
          class="w-full px-5 py-3 border border-blue-300 rounded-xl focus:ring-3 focus:ring-blue-400 focus:outline-none transition"
        />
      </div>

      <div>
        <label class="block text-sm font-semibold text-blue-700">Confirm New Password</label>
        <input
          type="password"
          name="confirm_password"
          required
          placeholder="••••••••"
          class="w-full px-5 py-3 border border-blue-300 rounded-xl focus:ring-3 focus:ring-blue-400 focus:outline-none transition"
        />
      </div>

      <button
        type="submit"
        class="w-full py-3 bg-blue-700 hover:bg-blue-800 text-white font-bold rounded-xl transition"
      >
        Update Password
      </button>
    </form>
  </div>

  <?php include '../includes/toast.php'; ?>

  <script>
    document.addEventListener('DOMContentLoaded', () => {
      const form = document.getElementById('adminResetForm');

      form.addEventListener('submit', async (e) => {
        e.preventDefault();

        const formData = new FormData(form);

        try {
          const res = await fetch(form.action, {
            method: 'POST',
            body: formData,
          });

          const data = await res.json();

          if (res.ok && data.success) {
            showToast(data.message || 'Password updated successfully!', 'success');
            setTimeout(() => {
              window.location.href = 'index.php?page=dashboard';
            }, 1500);
          } else {
            showToast(data.message || 'Password update failed.', 'error');
          }
        } catch (err) {
          showToast('An error occurred. Please try again.', 'error');
        }
      });
    });
  </script>

</body>
</html>
