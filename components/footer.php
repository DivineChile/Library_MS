<footer class="bg-slate-100 border-t border-slate-200 mt-12">
  <div class="max-w-7xl mx-auto px-4 py-10 sm:px-6 lg:px-12">
    <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
      
      <!-- Logo + Tagline -->
      <div>
        <h2 class="text-xl font-semibold text-slate-800">Library System</h2>
        <p class="text-sm text-slate-500 mt-2">
          Streamlined book borrowing and management for institutions.
        </p>
      </div>

      <!-- Quick Links -->
      <div>
        <h3 class="text-sm font-semibold text-slate-600 uppercase tracking-wide">Quick Links</h3>
        <ul class="mt-4 space-y-2">
          <li><a href="../dashboard/index.php?page=dashboard" class="text-slate-500 hover:text-blue-600 text-sm transition">Home</a></li>
          <li><a href="../dashboard/index.php?page=borrow" class="text-slate-500 hover:text-blue-600 text-sm transition">Borrow a book</a></li>
          <li><a href="../dashboard/index.php?page=return" class="text-slate-500 hover:text-blue-600 text-sm transition">Return a book</a></li>
          <li><a href="../dashboard/index.php?page=settings" class="text-slate-500 hover:text-blue-600 text-sm transition">Account</a></li>
        </ul>
      </div>

      <!-- Contact Info -->
      <div>
        <h3 class="text-sm font-semibold text-slate-600 uppercase tracking-wide">Contact</h3>
        <ul class="mt-4 space-y-2 text-sm text-slate-500">
          <li>Email: support@library.com</li>
          <li>Phone: +234 901 234 5678</li>
          <li>Address: 123 Academic Road, Lagos, Nigeria</li>
        </ul>
      </div>
    </div>

    <!-- Divider -->
    <div class="border-t border-slate-200 mt-10 pt-6 text-center text-sm text-slate-400">
      &copy; <span id="year"></span> Library System. All rights reserved.
    </div>
  </div>
</footer>

<!-- Optional JavaScript to set current year -->
<script>
  document.getElementById('year').textContent = new Date().getFullYear();
</script>
