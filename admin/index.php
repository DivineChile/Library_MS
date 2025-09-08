<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header('Location: ./login.php');
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Library Management System</title>
    <script src="https://unpkg.com/lucide@latest"></script>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="min-h-screen bg-gradient-to-br from-amber-50 to-yellow-100">
  
  <!-- Sidebar -->
  <?php include '../components/sidebar_admin.php'; ?>

  <!-- Main Layout -->
  <div class="lg:pl-64">
    
    <!-- Navbar -->
    <?php include '../components/header_admin.php'; ?>

    <!-- Main Content Area -->
    <main class="px-4 sm:px-6 lg:px-8 py-8">
      <div class="mx-auto max-w-7xl">
        
        <!-- CONTENT INJECTION POINT -->
        <div id="page-content">
            <?php 
                // Get the requested page from the query string, fallback to dashboard
                $page = isset($_GET['page']) ? $_GET['page'] : 'dashboard';

                // Whitelist of allowed pages (for security)
                $allowedPages = ['dashboard', 'manage_books', 'borrowed_books', 'overdue_books', 'manage_students', 'reports', 'settings'];

                // Fallback to dashboard if not allowed
                if (!in_array($page, $allowedPages)) {
                    $page = 'dashboard';
                }

                // Include the corresponding page
                include "./$page.php";
            ?>
        </div>

      </div>
    </main>

    <!-- Toast -->
    <?php include '../includes/toast.php'; ?>

    <!-- Footer -->
    <?php include '../components/footer_admin.php'; ?>
  </div>
</body>
</html>
