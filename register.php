<?php
// register.php
session_start();
if (isset($_SESSION['user_id'])) {
    header('Location: dashboard/index.php');
    exit();
}
?>

<!doctype html>
<html>
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Register - Library Management System</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="min-h-screen bg-gradient-to-br from-green-100 to-blue-200 flex items-center justify-center">

  <?php include './includes/toast.php'; ?>

  <div class="bg-white p-8 rounded-lg shadow-lg w-full max-w-lg">
    <h2 class="text-2xl font-bold text-center text-blue-600 mb-6">Student Registration</h2>
    <form id="registerForm" action="api/auth/register.php" method="POST" class="space-y-4">
      
      <div>
        <label class="block text-gray-700">Full Name</label>
        <input type="text" name="full_name" required class="w-full border border-gray-300 p-2 rounded focus:outline-none focus:ring-2 focus:ring-blue-400">
      </div>

      <div>
        <label class="block text-gray-700">School / Faculty</label>
        <select name="school" required class="w-full border border-gray-300 p-2 rounded focus:outline-none focus:ring-2 focus:ring-blue-400">
          <option value="">-- Select School --</option>
          <option>School of Applied Sciences</option>
          <option>School of Engineering</option>
          <option>School of Mathematics and Business Studies</option>
          <option>School of Safety, Lab and Technology</option>
        </select>
      </div>

      <div>
        <label class="block text-gray-700">Department</label>
        <select name="department" required class="w-full border border-gray-300 p-2 rounded focus:outline-none focus:ring-2 focus:ring-blue-400">
          <option value="">-- Select Department --</option>
          <option>Computer Science</option>
          <option>Electrical and Electronics</option>
          <option>Petroleum Marketing</option>
          <option>Industrial Safety</option>
          <option>Business Administration</option>
        </select>
      </div>

      <div>
        <label class="block text-gray-700">Matric Number</label>
        <input type="text" name="matric_number" required class="w-full border border-gray-300 p-2 rounded focus:outline-none focus:ring-2 focus:ring-blue-400">
      </div>

      <div>
        <label class="block text-gray-700">Email</label>
        <input type="email" name="email" required class="w-full border border-gray-300 p-2 rounded focus:outline-none focus:ring-2 focus:ring-blue-400">
      </div>

      <div>
        <label class="block text-gray-700">Password</label>
        <input type="password" name="password" required class="w-full border border-gray-300 p-2 rounded focus:outline-none focus:ring-2 focus:ring-blue-400">
      </div>

      <button type="submit" class="w-full bg-blue-600 text-white py-2 rounded hover:bg-blue-700">Register</button>

      <p class="text-center text-sm mt-4">
        Already registered? <a href="login.php" class="text-blue-600 hover:underline">Login here</a>
      </p>
    </form>
  </div>

  <script>
    document.getElementById('registerForm').addEventListener('submit', async function (e) {
      e.preventDefault();

      const formData = new FormData(this);

      try {
        const res = await fetch(this.action, {
          method: 'POST',
          body: formData
        });

        const data = await res.json();

        if (data.success) {
          showToast(data.message || 'Registration successful!', 'success');
          setTimeout(() => {
            window.location.href = 'login.php';
          }, 1500);
        } else {
          showToast(data.message || 'Registration failed.', 'error');
        }
      } catch (error) {
        showToast('An unexpected error occurred.', 'error');
      }
    });
  </script>
</body>
</html>
