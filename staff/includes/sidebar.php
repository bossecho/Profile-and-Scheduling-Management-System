 <!-- Sidebar -->
 <aside class="bg-white w-64 min-h-screen border-r border-gray-200 shadow-md flex flex-col">
    <div class="h-16 flex items-center justify-center border-b border-gray-200">
  <h1 class="text-xl font-bold text-blue-700 select-none">
    <?php 
    $name = isset($_SESSION["name"]) ? htmlspecialchars($_SESSION["name"]) : "Unknown";
    $role = isset($_SESSION["role"]) ? htmlspecialchars($_SESSION["role"]) : "Unknown";
    echo "$name ($role)";
?>
  </h1>
</div>
    <nav class="flex flex-col flex-grow py-6">
   

      <a href="profiling.php" class="flex items-center px-6 py-3 text-gray-700 hover:text-blue-700 hover:bg-blue-50 font-semibold rounded-l-lg transition">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 mr-3 text-gray-600 hover:text-blue-700" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
          <path stroke-linecap="round" stroke-linejoin="round" d="M5.121 17.804A9 9 0 1118.88 6.193M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
        </svg>
        My Profile
      </a>
      <a href="scheduling.php" class="mt-1 flex items-center px-6 py-3 text-gray-700 hover:text-blue-700 hover:bg-blue-50 font-semibold rounded-l-lg transition">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 mr-3 text-gray-600 hover:text-blue-700" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
          <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
        </svg>
        My Schedule
      </a>
      <a href="qualification.php" class="mt-1 flex items-center px-6 py-3 text-gray-700 hover:text-blue-700 hover:bg-blue-50 font-semibold rounded-l-lg transition">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 mr-3 text-gray-600 hover:text-blue-700" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
          <path stroke-linecap="round" stroke-linejoin="round" d="M12 14l9-5-9-5-9 5 9 5z" />
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l6.16-3.422a12.083 12.083 0 01.34 6.874L12 21l-6.5-3.548a12.083 12.083 0 01.34-6.874L12 14z" />
        </svg>
        My Qualification
      </a>

      <a href="account.php" class="mt-1 flex items-center px-6 py-3 text-gray-700 hover:text-blue-700 hover:bg-blue-50 font-semibold rounded-l-lg transition">
  <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 mr-3 text-gray-600 hover:text-blue-700" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
    <path stroke-linecap="round" stroke-linejoin="round" d="M5.121 17.804A13.937 13.937 0 0112 15c2.636 0 5.063.76 7.121 2.062M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
  </svg>
  Account Management
</a>


      <a href="includes/logout.php" class="mt-1 flex items-center px-6 py-3 text-gray-700 hover:text-red-700 hover:bg-red-50 font-semibold rounded-l-lg transition">
  <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 mr-3 text-gray-600 hover:text-red-700" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
    <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7" />
    <path stroke-linecap="round" stroke-linejoin="round" d="M3 12a9 9 0 0118 0 9 9 0 01-18 0z" />
  </svg>
  Logout
</a>


    </nav>



  </aside>
