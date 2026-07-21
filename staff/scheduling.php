<?php
session_start();
include("../connection.php");

// Check if user is logged in
if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>Sidebar Layout with Tailwind CSS and Icons</title>
<link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet" />
<!-- Bootstrap 5 CSS -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<!-- Bootstrap 5 JS (for modal functionality) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<body class="bg-gray-100 min-h-screen flex">

 <?php include 'includes/sidebar.php';?>


  <!-- Content area -->
  <main class="flex-1 p-8 bg-white overflow-auto">

     <div class="max-w-7xl mx-auto px-4 py-6 bg-white border border-gray-200 rounded-2xl shadow-md mb-10">
  <h1 class="text-2xl font-bold text-gray-800 mb-4"> Schedule Overview</h1>

  <section aria-label="Schedule list" class="flex flex-col space-y-4 max-h-[540px] pb-2 w-full">
  <?php
  include '../includes/db.php';

  // Escape the session variable for security
  $userId = $_SESSION["user_id"];

  // Prepare and execute the query
  $stmt = $pdo->prepare("
    SELECT schedule.*, staff_teacher.*
    FROM schedule
    INNER JOIN staff_teacher 
        ON schedule.person_id = staff_teacher.id
        AND staff_teacher.id = :user_id
    WHERE staff_teacher.role IN ('Teacher', 'Staff')
    ORDER BY schedule.schedule_id DESC
  ");

  // Bind the session user ID to the prepared statement
  $stmt->bindParam(':user_id', $userId, PDO::PARAM_INT);

  // Execute the query
  $stmt->execute();

  // Loop through the schedule entries
  while ($row = $stmt->fetch()):
  ?>
    <!-- Each schedule item displayed as a card -->
    <article class="w-full bg-blue-50 border border-blue-300 rounded-lg p-4 shadow-sm">
      <h2 class="text-lg font-semibold text-blue-900 mb-1">
        <?= htmlspecialchars($row['subject']); ?>
      </h2>
      <p class="text-sm text-blue-800 mb-1">
        <strong>Staff:</strong> <?= htmlspecialchars($row['staff_teacher_name']); ?>
      </p>
      <p class="text-sm text-blue-800 mb-1">
        <strong>Room:</strong> <?= htmlspecialchars($row['room']); ?>
      </p>
      <p class="text-sm text-blue-800 mb-1">
        <strong>Day:</strong> <?= htmlspecialchars($row['day']); ?>
      </p>
      <p class="text-sm text-blue-800">
        <strong>Time:</strong> <?= htmlspecialchars($row['time_slot']); ?>
      </p>
    </article>
  <?php endwhile; ?>
</section>


</div>
  </main>
  <?php include '../includes/footer.php';?>
</body>
</html>

