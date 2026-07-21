

<!-- Sidebar -->
 <aside class="bg-white w-64 min-h-screen border-r border-gray-200 shadow-md flex flex-col">
    <div class="h-16 flex items-center justify-center border-b border-gray-200">
  <h1 class="text-xl font-bold text-blue-700 select-none">
    <?php 
       echo isset($_SESSION["role"]) ? htmlspecialchars($_SESSION["role"]) : "Unknown"; 
    ?>
  </h1>
</div>
    <nav class="flex flex-col flex-grow py-6">
    <a href="../modules/dashboard.php" class="flex items-center px-6 py-3 text-gray-700 hover:text-blue-700 hover:bg-blue-50 font-semibold rounded-l-lg transition">
    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 mr-3 text-gray-600 hover:text-blue-700" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
        <path stroke-linecap="round" stroke-linejoin="round" d="M3 3h18v18H3V3z" />
        <path stroke-linecap="round" stroke-linejoin="round" d="M9 9h6v6H9V9z" />
    </svg>
    Dashboard
</a>

      <a href="../modules/profiling.php" class="flex items-center px-6 py-3 text-gray-700 hover:text-blue-700 hover:bg-blue-50 font-semibold rounded-l-lg transition">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 mr-3 text-gray-600 hover:text-blue-700" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
          <path stroke-linecap="round" stroke-linejoin="round" d="M5.121 17.804A9 9 0 1118.88 6.193M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
        </svg>
        Profiling
      </a>
      <a href="../modules/scheduling.php" class="mt-1 flex items-center px-6 py-3 text-gray-700 hover:text-blue-700 hover:bg-blue-50 font-semibold rounded-l-lg transition">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 mr-3 text-gray-600 hover:text-blue-700" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
          <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
        </svg>
        Scheduling
      </a>
      <a href="../modules/qualification.php" class="mt-1 flex items-center px-6 py-3 text-gray-700 hover:text-blue-700 hover:bg-blue-50 font-semibold rounded-l-lg transition">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 mr-3 text-gray-600 hover:text-blue-700" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
          <path stroke-linecap="round" stroke-linejoin="round" d="M12 14l9-5-9-5-9 5 9 5z" />
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l6.16-3.422a12.083 12.083 0 01.34 6.874L12 21l-6.5-3.548a12.083 12.083 0 01.34-6.874L12 14z" />
        </svg>
        Qualification
      </a>

      <a href="../modules/user_accounts.php" class="mt-1 flex items-center px-6 py-3 text-gray-700 hover:text-blue-700 hover:bg-blue-50 font-semibold rounded-l-lg transition">
  <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 mr-3 text-gray-600 hover:text-blue-700" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
    <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a4 4 0 00-5-3.87M9 20H4v-2a4 4 0 015-3.87m4-7.13a4 4 0 100 8 4 4 0 000-8zm6 4a4 4 0 11-8 0 4 4 0 018 0z" />
  </svg>
  User Management
</a>
      <a href="../includes/logout.php" class="mt-1 flex items-center px-6 py-3 text-gray-700 hover:text-red-700 hover:bg-red-50 font-semibold rounded-l-lg transition">
  <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 mr-3 text-gray-600 hover:text-red-700" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
    <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7" />
    <path stroke-linecap="round" stroke-linejoin="round" d="M3 12a9 9 0 0118 0 9 9 0 01-18 0z" />
  </svg>
  Logout
</a>


    </nav>



  </aside>
