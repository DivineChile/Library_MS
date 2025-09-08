<?php
// admin_register.php
session_start();
// Optional: redirect if already logged in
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
  <title>Admin Registration - Library Management System</title>
  <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="min-h-screen bg-gradient-to-br from-purple-300 via-violet-400 to-purple-600 flex items-center justify-center">

  <div class="bg-white p-8 rounded-3xl shadow-xl w-full max-w-md">
    <h2 class="text-3xl font-extrabold mb-8 text-center text-purple-900">Register Admin</h2>

    <form id="adminRegisterForm" action="../api/auth/admin_register.php" method="POST" class="space-y-6">
      <div>
        <label class="block text-sm font-semibold text-purple-700">Full Name</label>
        <input
          type="text"
          name="full_name"
          required
          placeholder="John Doe"
          class="w-full px-5 py-3 border border-purple-300 rounded-xl focus:ring-3 focus:ring-purple-400 focus:outline-none transition"
        />
      </div>

      <div>
        <label class="block text-sm font-semibold text-purple-700">Email Address</label>
        <input
          type="email"
          name="email"
          required
          placeholder="admin@example.com"
          class="w-full px-5 py-3 border border-purple-300 rounded-xl focus:ring-3 focus:ring-purple-400 focus:outline-none transition"
        />
      </div>

      <div>
        <label class="block text-sm font-semibold text-purple-700">Password</label>
        <input
          type="password"
          name="password"
          required
          placeholder="••••••••"
          class="w-full px-5 py-3 border border-purple-300 rounded-xl focus:ring-3 focus:ring-purple-400 focus:outline-none transition"
        />
      </div>

      <button
        type="submit"
        class="w-full py-3 bg-purple-700 hover:bg-purple-800 text-white font-bold rounded-xl transition"
      >
        Register
      </button>

      <p class="text-center text-sm text-purple-900 mt-4">
        Already have an account?
        <a href="./login.php" class="text-purple-600 hover:underline font-semibold">Sign in here</a>
      </p>
    </form>
  </div>

  <?php include '../includes/toast.php'; ?>

  <script>
    document.addEventListener('DOMContentLoaded', () => {
      const form = document.getElementById('adminRegisterForm');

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
            showToast(data.message || 'Registration successful!', 'success');
            setTimeout(() => {
              window.location.href = './login.php';
            }, 1500);
          } else {
            showToast(data.message || 'Registration failed.', 'error');
          }
        } catch (err) {
          showToast('An error occurred. Please try again.', 'error');
        }
      });
    });
  </script>

</body>
</html>
