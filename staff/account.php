<?php
session_start();
include("../connection.php");

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit();
}

$userId = $_SESSION["user_id"];
$query = mysqli_query($conn, "SELECT * FROM staff_teacher WHERE id = '$userId'");
$user = mysqli_fetch_assoc($query);

// Safe defaults
$name = $user['name'] ?? 'N/A';
$email = $user['email'] ?? 'N/A';
$contact = $user['contact'] ?? 'N/A';
$role = ucfirst($user['role']) ?? 'Staff';
$department = $user['department'] ?? 'N/A';
$skills = $user['skills'] ?? 'Not specified';
$experience = $user['experience'] ?? 'Not specified';
$password = $user['password'] ?? '********'; // placeholder
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Profile Info</title>
  <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet" />
  <link href="https://unpkg.com/boxicons@2.0.9/css/boxicons.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-gray-100 min-h-screen flex">

<?php include 'includes/sidebar.php';?>

<main class="flex-1 p-8 bg-white overflow-auto">
     <h1 class="text-2xl font-bold text-gray-800 mb-4"> My Account</h1>

  <section class="max-w-4xl mx-auto p-6 bg-white shadow-lg rounded-2xl mt-10">
    <article class="border-l-4 border-indigo-600 pl-8 mb-12 pb-8">
      <header class="mb-6 flex justify-between items-center">
        <div>
          <h2 class="text-3xl font-extrabold text-gray-900"><?= htmlspecialchars($name) ?></h2>
          <p class="text-indigo-600 uppercase font-semibold tracking-wide text-sm">
            <?= htmlspecialchars($role) ?> - <?= htmlspecialchars($department) ?>
          </p>
        </div>
<div class="container my-3">
  <div class="d-flex flex-wrap gap-2 justify-content-start">
        <!-- Change Email Button -->
<a href="#"
   class="btn btn-sm btn-warning"
   data-bs-toggle="modal"
   data-bs-target="#emailModal"
   data-id="<?= $user['id']; ?>"
   data-email="<?= htmlspecialchars($user['email']); ?>">
   Change Email
</a>

<!-- Change Email Modal -->
<div class="modal fade" id="emailModal" tabindex="-1" aria-labelledby="emailModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <form id="email-form" action="action/update_email.php" method="POST">
        <div class="modal-header">
          <h5 class="modal-title" id="emailModalLabel">Change Email Address</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>

        <div class="modal-body">
          <!-- Hidden ID -->
          <input type="hidden" name="id" id="email-id" />

          <!-- Email -->
          <div class="mb-3">
            <label for="new-email" class="form-label">New Email</label>
            <input type="email" id="new-email" name="email" class="form-control" required />
          </div>
        </div>

        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
          <button type="submit" class="btn btn-primary">Update Email</button>
        </div>
      </form>
    </div>
  </div>
</div>

 
        <!-- Edit Button -->
        <a href="#" 
           class="btn btn-sm btn-primary"
           data-bs-toggle="modal"
           data-bs-target="#editModal"
           data-id="<?= $user['id']; ?>"
           data-email="<?= htmlspecialchars($user['email']); ?>"
           data-password="<?= htmlspecialchars($user['password']); ?>">
           Change Password?
        </a>

       <!-- Edit Modal -->
<div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="editModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <form id="edit-form" action="action/update_account.php" method="POST">
        <div class="modal-header">
          <h5 class="modal-title" id="editModalLabel">Edit Staff/Teacher Profile</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <!-- Hidden ID -->
          <input type="hidden" name="id" id="edit-id" />

          <!-- Email -->
          <div class="mb-3">
            <label for="edit-email" class="form-label">Email</label>
            <input type="email" id="edit-email" name="email" class="form-control" required />
          </div>

         <!-- New Password -->
<div class="mb-3">
  <label for="edit-password" class="form-label">New Password</label>
  <input type="password" id="edit-password" name="password" class="form-control" required />
</div>

<!-- Confirm Password -->
<div class="mb-3">
  <label for="confirm-password" class="form-label">Confirm Password</label>
  <input type="password" id="confirm-password" name="confirm_password" class="form-control" required />
</div>

        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
          <button type="submit" class="btn btn-primary">Save changes</button>
        </div>
      </form>
    </div>
  </div>
</div>

 </div>
</div>

      </header>

      <div class="mb-6 text-gray-600 text-sm space-y-2">
        <p><strong>Email (Username):</strong> <?= htmlspecialchars($email) ?></p>
        <p><strong>Password:</strong> <span class="font-mono"><?= htmlspecialchars($password) ?></span></p>
        <p><strong>Phone:</strong> <?= htmlspecialchars($contact) ?></p>
      </div>
    </article>
  </section>
</main>


<!-- JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
  // Auto-fill modal fields
  const editModal = document.getElementById('editModal');
  editModal.addEventListener('show.bs.modal', function (event) {
    const button = event.relatedTarget;
    const id = button.getAttribute('data-id');
    const email = button.getAttribute('data-email');
    const password = button.getAttribute('data-password');

    document.getElementById('edit-id').value = id;
    document.getElementById('edit-email').value = email;

  });
</script>

<script>
document.addEventListener('DOMContentLoaded', () => {
  const emailModal = document.getElementById('emailModal');
  emailModal.addEventListener('show.bs.modal', function (event) {
    const button = event.relatedTarget;
    const userId = button.getAttribute('data-id');
    const email = button.getAttribute('data-email');

    document.getElementById('email-id').value = userId;
    document.getElementById('new-email').value = email;
  });
});
</script>


</body>
</html>
