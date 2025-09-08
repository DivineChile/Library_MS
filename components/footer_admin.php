<footer class="bg-gray-900 border-t border-gray-700 mt-12">
  <div class="max-w-7xl mx-auto px-4 py-10 sm:px-6 lg:px-12">
    <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
      
      <!-- Logo + Tagline -->
      <div>
        <h2 class="text-xl font-semibold text-gray-100">Library Admin Panel</h2>
        <p class="text-sm text-gray-400 mt-2">
          Centralized control and oversight for library operations.
        </p>
      </div>

      <!-- Quick Links -->
      <div>
        <h3 class="text-sm font-semibold text-gray-300 uppercase tracking-wide">Quick Links</h3>
        <ul class="mt-4 space-y-2">
          <li><a href="../dashboard/index.php?page=dashboard" class="text-gray-400 hover:text-amber-400 text-sm transition">Dashboard</a></li>
          <li><a href="../dashboard/index.php?page=manage_books" class="text-gray-400 hover:text-amber-400 text-sm transition">Manage Books</a></li>
          <li><a href="../dashboard/index.php?page=manage_students" class="text-gray-400 hover:text-amber-400 text-sm transition">Manage Students</a></li>
          <li><a href="../dashboard/index.php?page=reports" class="text-gray-400 hover:text-amber-400 text-sm transition">Reports</a></li>
        </ul>
      </div>

      <!-- Contact Info -->
      <div>
        <h3 class="text-sm font-semibold text-gray-300 uppercase tracking-wide">Contact</h3>
        <ul class="mt-4 space-y-2 text-sm text-gray-400">
          <li>Email: admin-support@library.com</li>
          <li>Phone: +234 901 234 5678</li>
          <li>Address: 123 Admin HQ, Lagos, Nigeria</li>
        </ul>
      </div>
    </div>

    <!-- Divider -->
    <div class="border-t border-gray-700 mt-10 pt-6 text-center text-sm text-gray-500">
      &copy; <span id="year"></span> Library Admin Panel. All rights reserved.
    </div>
  </div>
</footer>

<!-- Optional JavaScript to set current year -->
<script>
  document.getElementById('year').textContent = new Date().getFullYear();
</script>
