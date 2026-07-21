<?php 
session_start();

// Check if user is logged in
if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit();
  }
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Sidebar Layout with Tailwind CSS and Icons</title>
  <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet" />
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <link href="https://unpkg.com/boxicons@2.0.9/css/boxicons.min.css" rel="stylesheet">
</head>
<body class="bg-gray-100 min-h-screen flex">

  <?php include '../includes/sidebar.php';?>

  <!-- Content area -->
  <main class="flex-1 p-8 bg-white overflow-auto">
    <header class="mb-8">
      <h1 class="text-2xl font-bold text-gray-800">Staff & Teacher Dashboard</h1>
      <p class="text-gray-600 mt-1">Basic analytics overview</p>
    </header>

    <section class="grid grid-cols-1 sm:grid-cols-3 gap-6 text-center">
      <div class="bg-white rounded shadow-lg p-6 mb-6">
        <h2 class="text-lg font-semibold text-gray-700">Total Staff</h2>
        <p class="text-3xl font-bold text-blue-600 mt-2">45</p>
      </div>
      <div class="bg-white rounded shadow-lg p-6 mb-6">
        <h2 class="text-lg font-semibold text-gray-700">Total Teachers</h2>
        <p class="text-3xl font-bold text-green-600 mt-2">75</p>
      </div>
      <div class="bg-white rounded shadow-lg p-6 mb-6">
        <h2 class="text-lg font-semibold text-gray-700">Scheduled Classes</h2>
        <p class="text-3xl font-bold text-purple-600 mt-2">112</p>
      </div>
    </section>

    <section class="grid grid-cols-1 md:grid-cols-2 gap-8">
      <div class="bg-white rounded shadow-lg p-6 mb-6">
        <h3 class="text-xl font-semibold mb-4 text-gray-800">Staff & Teachers by Department</h3>
        <canvas id="departmentChart" aria-label="Pie chart showing staff and teachers by department" role="img"></canvas>
      </div>

      <div class="bg-white rounded shadow-lg p-6 mb-6">
        <h3 class="text-xl font-semibold mb-4 text-gray-800">Schedule Distribution by Day</h3>
        <canvas id="scheduleDaysChart" aria-label="Bar chart showing schedule counts by day" role="img"></canvas>
      </div>
    </section>

    <section class="bg-white rounded shadow-lg p-6 max-w-2xl mx-auto mb-6">
      <h3 class="text-xl font-semibold mb-4 text-gray-800">Qualifications Summary</h3>
      <canvas id="qualificationChart" aria-label="Horizontal bar chart showing count per qualification degree" role="img"></canvas>
    </section>
  </main>

  <?php include '../includes/footer.php';?>

  <script>
    const departmentCtx = document.getElementById('departmentChart').getContext('2d');
    const departmentChart = new Chart(departmentCtx, {
      type: 'pie',
      data: {
        labels: ['Mathematics', 'Science', 'English', 'Arts', 'Administration', 'Sports'],
        datasets: [{
          data: [20, 30, 25, 10, 15, 20],
          backgroundColor: ['#3b82f6', '#22c55e', '#f59e0b', '#a855f7', '#f472b6', '#06b6d4'],
        }]
      },
      options: { responsive: true, plugins: { legend: { position: 'bottom' } } }
    });

    const scheduleDaysCtx = document.getElementById('scheduleDaysChart').getContext('2d');
    const scheduleDaysChart = new Chart(scheduleDaysCtx, {
      type: 'bar',
      data: {
        labels: ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'],
        datasets: [{
          label: 'Scheduled Classes',
          data: [20, 18, 22, 15, 25, 7, 5],
          backgroundColor: '#3b82f6'
        }]
      },
      options: {
        responsive: true,
        scales: { y: { beginAtZero: true } },
        plugins: { legend: { display: false } }
      }
    });

    const qualificationCtx = document.getElementById('qualificationChart').getContext('2d');
    const qualificationChart = new Chart(qualificationCtx, {
      type: 'bar',
      data: {
        labels: ['B.Ed', 'MCS', 'PhD Physics', 'M Math', 'Diploma Arts', 'B Admin'],
        datasets: [{
          label: 'Count',
          data: [30, 20, 10, 15, 12, 8],
          backgroundColor: '#6366f1'
        }]
      },
      options: {
        indexAxis: 'y',
        responsive: true,
        scales: { x: { beginAtZero: true } },
        plugins: { legend: { display: false } }
      }
    });
  </script>
</body>
</html>

