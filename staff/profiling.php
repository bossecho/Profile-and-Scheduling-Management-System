<?php
session_start();
include("../connection.php");

// Check if user is logged in
if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit();
}

$userId = $_SESSION["user_id"];

// Fetch user data from DB
$query = mysqli_query($conn, "SELECT * FROM staff_teacher WHERE id = '$userId'");
$user = mysqli_fetch_assoc($query);

// Set default values in case some fields are NULL
$name = $user['name'] ?? 'N/A';
$email = $user['email'] ?? 'N/A';
$contact = $user['contact'] ?? 'N/A';
$role = ucfirst($user['role']) ?? 'Staff';
$department = $user['department'] ?? 'N/A';
$skills = $user['skills'] ?? 'Not specified';
$experience = $user['experience'] ?? 'Not specified';
?>

<!DOCTYPE html>
<html lang="en">
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>Sidebar Layout with Tailwind CSS and Icons</title>
<link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet" />
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.min.js"></script>
<link href="https://unpkg.com/boxicons@2.0.9/css/boxicons.min.css" rel="stylesheet">

<body class="bg-gray-100 min-h-screen flex">

 <?php include 'includes/sidebar.php';?>

  <!-- Content area -->
  <main class="flex-1 p-8 bg-white overflow-auto">
    <h1 class="text-2xl font-bold text-gray-800 mb-4"> My Profile</h1>


  <!-- Profile Card -->
<section class="max-w-4xl mx-auto p-6 bg-white shadow-lg rounded-2xl mt-10">
  <article class="border-l-4 border-indigo-600 pl-8 mb-12 pb-8">
    <header class="mb-6">
      <h2 class="text-3xl font-extrabold text-gray-900"><?= htmlspecialchars($name) ?></h2>
      <p class="text-indigo-600 uppercase font-semibold tracking-wide text-sm"><?= htmlspecialchars($role) ?> - <?= htmlspecialchars($department) ?></p>
      <div class="mt-2 text-gray-600 space-x-4 text-sm">
        <span><strong>Email:</strong> <?= htmlspecialchars($email) ?></span>
        <span><strong>Phone:</strong> <?= htmlspecialchars($contact) ?></span>
      </div>
    </header>

    <section class="mb-6">
      <h3 class="text-xl font-semibold border-b border-gray-300 pb-1 mb-3 text-gray-800">Skills</h3>
      <p class="text-gray-700 leading-relaxed"><?= nl2br(htmlspecialchars($skills)) ?></p>
    </section>

    <section>
      <h3 class="text-xl font-semibold border-b border-gray-300 pb-1 mb-3 text-gray-800">Experience</h3>
      <p class="text-gray-700 leading-relaxed"><?= nl2br(htmlspecialchars($experience)) ?></p>
    </section>
  </article>
</section>

    
  </main>
  

  <?php include '../includes/footer.php';?>
 
</body>
</html>

