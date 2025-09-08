<?php
// admin_login.php
session_start();
if (isset($_SESSION['admin_id'])) {
    header('Location: dashboard/index.php?page=dashboard');
    exit();
}
?>

<!doctype html>
<html>
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Admin Login - Library Management System</title>
  <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="min-h-screen bg-gradient-to-br from-teal-300 via-green-400 to-emerald-500 flex items-center justify-center">

  <div class="bg-white p-8 rounded-3xl shadow-xl w-full max-w-md">
    <h2 class="text-3xl font-extrabold mb-8 text-center text-emerald-900">Admin Login</h2>

    <form id="adminLoginForm" action="../api/auth/admin_login.php" method="POST" class="space-y-6">
      <div>
        <label class="block text-sm font-semibold text-emerald-700">Email Address</label>
        <input
          type="email"
          name="email"
          required
          placeholder="admin@example.com"
          class="w-full px-5 py-3 border border-emerald-300 rounded-xl focus:ring-3 focus:ring-emerald-400 focus:outline-none transition"
        />
      </div>

      <div>
        <label class="block text-sm font-semibold text-emerald-700">Password</label>
        <input
          type="password"
          name="password"
          required
          placeholder="••••••••"
          class="w-full px-5 py-3 border border-emerald-300 rounded-xl focus:ring-3 focus:ring-emerald-400 focus:outline-none transition"
        />
      </div>

      <button
        type="submit"
        class="w-full py-3 bg-emerald-700 hover:bg-emerald-800 text-white font-bold rounded-xl transition"
      >
        Sign In
      </button>

      <p class="text-center text-sm text-emerald-900 mt-4">
        Forgot your password?
        <a href="./admin_forgot_password.php" class="text-emerald-600 hover:underline font-semibold">Reset it here</a>
      </p>
    </form>
  </div>

  <?php include '../includes/toast.php'; ?>

  <script>
    document.addEventListener('DOMContentLoaded', () => {
      const form = document.getElementById('adminLoginForm');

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
            showToast(data.message || 'Login successful!', 'success');
            setTimeout(() => {
              window.location.href = 'index.php?page=dashboard';
            }, 1500);
          } else {
            showToast(data.message || 'Invalid email or password.', 'error');
          }
        } catch (err) {
          showToast('An error occurred. Please try again.', 'error');
        }
      });
    });
  </script>

</body>
</html>
