<?php
$user_name = $_SESSION['user_name'];
?>

<!-- navbar.php -->
<header class="sticky top-0 z-30 bg-white/80 backdrop-blur-xl border-b border-slate-200/50 shadow-sm">
  <div class="flex h-16 items-center justify-between px-4 sm:px-6 lg:px-12">
    
    <!-- Left side -->
    <div class="flex items-center space-x-4">
      
      <!-- Menu toggle (mobile only) -->
      <button id="menu-toggle" class="lg:hidden p-2 rounded-lg hover:bg-slate-100 transition-colors">
        <i data-lucide="menu" class="h-5 w-5 text-slate-600"></i>
      </button>

      <!-- Search input (desktop) -->
      <div class="relative hidden sm:block">
        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
          <i data-lucide="search" class="h-4 w-4 text-slate-400"></i>
        </div>
        <input
          type="text"
          placeholder="Search books, members..."
          class="block w-80 pl-10 pr-4 py-2 border border-slate-200 rounded-xl bg-slate-50/50 text-sm placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-400 transition-colors"
        />
      </div>
    </div>

    <!-- Right side -->
    <div class="flex items-center space-x-4">

      <!-- Search icon (mobile only) -->
      <button class="sm:hidden p-2 rounded-lg hover:bg-slate-100 transition-colors">
        <i data-lucide="search" class="h-5 w-5 text-slate-600"></i>
      </button>

      <!-- User info -->
      <div class="flex items-center space-x-3">
        <div class="hidden sm:block text-right">
          <p class="text-sm font-medium text-slate-800"><?= $user_name ?></p>
          <p class="text-xs text-slate-500">Student</p>
        </div>
        <div class="h-8 w-8 rounded-full bg-gradient-to-br from-blue-500 to-indigo-600 flex items-center justify-center shadow-lg">
          <i data-lucide="user" class="h-4 w-4 text-white"></i>
        </div>
      </div>

    </div>
  </div>
</header>
<script>
    document.addEventListener('DOMContentLoaded', () => {
    const sidebar = document.getElementById('sidebar');
    const menuBtn = document.getElementById('menu-toggle');

    menuBtn.addEventListener('click', () => {
        if (sidebar.classList.contains('-translate-x-full')) {
        sidebar.classList.remove('-translate-x-full');
        } else {
        sidebar.classList.add('-translate-x-full');
        }
    });
    });
</script>
