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
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>Sidebar Layout with Tailwind CSS and Icons</title>
<link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet" />
<!-- Bootstrap 5 CSS -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<!-- Bootstrap 5 JS (for modal functionality) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<body class="bg-gray-100 min-h-screen flex">

 <?php include '../includes/sidebar.php';?>


  <!-- Content area -->
  <main class="flex-1 p-8 bg-white overflow-auto">

      <!-- Scheduling -->
      <section role="tabpanel" id="schedule-panel" aria-labelledby="schedule-tab" class="tab-content max-w-5xl mx-auto">
      <h2 class="text-2xl font-semibold mb-4 text-gray-800">Scheduling  Staff / Teacher</h2>

    <!-- Button to trigger modal -->
<button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#scheduleModal">
  Add Schedule
</button>

<!-- Schedule Modal -->
<div class="modal fade" id="scheduleModal" tabindex="-1" aria-labelledby="scheduleModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content">
    <form id="schedule-form" action="../action/add_schedule.php" method="POST" aria-label="Add schedule form">
        <div class="modal-header">
          <h5 class="modal-title" id="scheduleModalLabel">Add Schedule</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        
        <div class="modal-body">
          <div class="row g-3">
            <!-- Day -->
            <div class="col-md-6">
              <label for="day" class="form-label">Day</label>
              <select id="day" name="day" class="form-select" required>
                <option value="" disabled selected>Select day</option>
                <option>Monday</option>
                <option>Tuesday</option>
                <option>Wednesday</option>
                <option>Thursday</option>
                <option>Friday</option>
                <option>Saturday</option>
                <option>Sunday</option>
              </select>
            </div>

            <!-- Subject -->
            <div class="col-md-6">
              <label for="subject" class="form-label">Subject</label>
              <input type="text" id="subject" name="subject" class="form-control" placeholder="Enter subject name" required />
            </div>

            <!-- Room -->
            <div class="col-md-6">
              <label for="room" class="form-label">Room</label>
              <input type="text" id="room" name="room" class="form-control" placeholder="Enter room number" required />
            </div>

            <!-- Time Slot -->
            <div class="col-md-6">
  <label for="time-slot" class="form-label">Time Slot</label>
  <select id="time-slot" name="time_slot" class="form-control" required>
    <option value="" disabled selected>Select time slot</option>
    <option value="08:00 - 09:00">08:00 - 09:00</option>
    <option value="09:00 - 10:00">09:00 - 10:00</option>
    <option value="10:00 - 11:00">10:00 - 11:00</option>
    <option value="11:00 - 12:00">11:00 - 12:00</option>
    <!-- 12:00 - 1:00 is break -->
    <option value="13:00 - 14:00">13:00 - 14:00</option>
    <option value="14:00 - 15:00">14:00 - 15:00</option>
    <option value="15:00 - 16:00">15:00 - 16:00</option>
    <option value="16:00 - 17:00">16:00 - 17:00</option>
  </select>
</div>
            
<select id="staff-teacher" name="staff-teacher" class="form-control" required>
  <option value="" disabled selected>Select staff/teachers</option>
  <?php
  include '../includes/db.php';
  $stmt = $pdo->query("SELECT id, name, role FROM staff_teacher ORDER BY name ASC");
  while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
      $name = htmlspecialchars($row['name']);
      $role = htmlspecialchars($row['role']);
      echo "<option value=\"{$row['id']}|{$name}\">{$name} ({$role})</option>";
  }
  ?>
</select>
          </div>
        </div>

        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
          <button type="submit" class="btn btn-primary">Add Schedule</button>
        </div>
      </form>
    </div>
  </div>
</div>


      <p class="mb-4 text-gray-600">Manage  Staff / Teacher schedules below:</p>

      <?php if (isset($_GET['error']) && $_GET['error'] === 'duplicate'): ?>
  <div class="alert alert-warning">Schedule conflict: Staff/Teacher already has a schedule at this time.</div>
<?php endif; ?>




  <div class="max-w-7xl mx-auto px-4 py-6 bg-white border border-gray-200 rounded-2xl shadow-md mb-10">
  <h1 class="text-2xl font-bold text-gray-800 mb-4">Staff / Teacher Schedule Overview</h1>

 <section aria-label="Schedule list" class="schedule-container">
  <div class="schedule-header">
    <h2 class="schedule-title">📅 Class Schedule</h2>
    <span class="schedule-count"><?= $stmt->rowCount(); ?> sessions</span>
  </div>
  
  <div class="schedule-grid">
    <?php
      include '../includes/db.php';
      $stmt = $pdo->query("
        SELECT schedule.*, staff_teacher.*
        FROM schedule
        INNER JOIN staff_teacher 
            ON schedule.person_id = staff_teacher.id
        WHERE staff_teacher.role IN ('Teacher', 'Staff')
        ORDER BY 
          FIELD(day, 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday'),
          schedule.time_slot ASC
      ");
      
      $current_day = '';
      while ($row = $stmt->fetch()):
        // Group by day
        if ($current_day != $row['day']) {
          if ($current_day != '') {
            echo '</div>'; // Close previous day group
          }
          $current_day = $row['day'];
          echo '<div class="day-group">';
          echo '<div class="day-header">' . htmlspecialchars($row['day']) . '</div>';
          echo '<div class="day-schedule">';
        }
    ?>
      <article class="schedule-card <?= strtolower($row['time_slot']) == 'morning' ? 'morning' : (strtolower($row['time_slot']) == 'afternoon' ? 'afternoon' : 'evening') ?>">
        <div class="card-header">
          <div class="time-badge">
            <?php
              $time_icon = strtolower($row['time_slot']) == 'morning' ? '🌅' : 
                          (strtolower($row['time_slot']) == 'afternoon' ? '☀️' : '🌙');
              echo $time_icon . ' ' . htmlspecialchars($row['time_slot']);
            ?>
          </div>
          <span class="room-badge">🏛️ <?= htmlspecialchars($row['room']); ?></span>
        </div>
        
        <h3 class="subject-title"><?= htmlspecialchars($row['subject']); ?></h3>
        
        <div class="instructor-info">
          <div class="avatar">👤</div>
          <div>
            <div class="instructor-name"><?= htmlspecialchars($row['staff_teacher_name']); ?></div>
            <div class="instructor-role"><?= htmlspecialchars($row['role']); ?></div>
          </div>
        </div>
        
        <div class="card-footer">
          <span class="status-badge active">● Active</span>
          <span class="duration">⏱️ 1hr</span>
        </div>
      </article>
    <?php endwhile; 
      if ($current_day != '') {
        echo '</div></div>'; // Close last day group
      }
    ?>
  </div>
</section>

<style>
.schedule-container {
  background: #f8fafc;
  border-radius: 16px;
  padding: 24px;
  max-height: 600px;
  overflow-y: auto;
  box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
}

.schedule-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 20px;
  padding-bottom: 12px;
  border-bottom: 2px solid #e2e8f0;
}

.schedule-title {
  font-size: 1.5rem;
  font-weight: 700;
  color: #1e293b;
  margin: 0;
}

.schedule-count {
  background: #3b82f6;
  color: white;
  padding: 4px 12px;
  border-radius: 20px;
  font-size: 0.875rem;
  font-weight: 600;
}

.schedule-grid {
  display: flex;
  flex-direction: column;
  gap: 24px;
}

.day-group {
  background: white;
  border-radius: 12px;
  padding: 16px;
  box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
}

.day-header {
  font-size: 1.1rem;
  font-weight: 700;
  color: #0f172a;
  padding-bottom: 12px;
  margin-bottom: 12px;
  border-bottom: 3px solid #3b82f6;
  display: flex;
  align-items: center;
  gap: 8px;
}

.day-header::before {
  content: "📌";
  font-size: 1.1rem;
}

.day-schedule {
  display: grid;
  grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
  gap: 16px;
}

.schedule-card {
  background: #ffffff;
  border: 1px solid #e2e8f0;
  border-radius: 12px;
  padding: 16px;
  transition: all 0.2s ease;
  position: relative;
  overflow: hidden;
}

.schedule-card::before {
  content: '';
  position: absolute;
  top: 0;
  left: 0;
  width: 4px;
  height: 100%;
  background: #3b82f6;
}

.schedule-card.morning::before {
  background: #f59e0b;
}

.schedule-card.afternoon::before {
  background: #10b981;
}

.schedule-card.evening::before {
  background: #6366f1;
}

.schedule-card:hover {
  transform: translateY(-2px);
  box-shadow: 0 8px 25px rgba(0, 0, 0, 0.08);
  border-color: #3b82f6;
}

.card-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 12px;
}

.time-badge {
  background: #f1f5f9;
  padding: 4px 12px;
  border-radius: 20px;
  font-size: 0.75rem;
  font-weight: 600;
  color: #334155;
}

.room-badge {
  background: #e2e8f0;
  padding: 4px 10px;
  border-radius: 20px;
  font-size: 0.75rem;
  color: #475569;
}

.subject-title {
  font-size: 1.1rem;
  font-weight: 700;
  color: #0f172a;
  margin: 0 0 12px 0;
}

.instructor-info {
  display: flex;
  align-items: center;
  gap: 12px;
  background: #f8fafc;
  padding: 8px 12px;
  border-radius: 8px;
  margin-bottom: 12px;
}

.avatar {
  width: 36px;
  height: 36px;
  background: #3b82f6;
  border-radius: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
  color: white;
  font-size: 1.2rem;
}

.instructor-name {
  font-weight: 600;
  color: #0f172a;
  font-size: 0.95rem;
}

.instructor-role {
  font-size: 0.75rem;
  color: #64748b;
}

.card-footer {
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding-top: 12px;
  border-top: 1px solid #f1f5f9;
}

.status-badge {
  font-size: 0.75rem;
  color: #10b981;
  font-weight: 600;
}

.duration {
  font-size: 0.75rem;
  color: #64748b;
}

/* Scrollbar styling */
.schedule-container::-webkit-scrollbar {
  width: 6px;
}

.schedule-container::-webkit-scrollbar-track {
  background: #f1f5f9;
  border-radius: 10px;
}

.schedule-container::-webkit-scrollbar-thumb {
  background: #cbd5e1;
  border-radius: 10px;
}

.schedule-container::-webkit-scrollbar-thumb:hover {
  background: #94a3b8;
}

/* Responsive */
@media (max-width: 640px) {
  .day-schedule {
    grid-template-columns: 1fr;
  }
  
  .schedule-container {
    padding: 16px;
    max-height: 400px;
  }
}
</style>

</div>

      <!-- Search container -->
<div class="w-full max-w-5xl flex flex-wrap sm:flex-nowrap items-center gap-2 mb-4">
  <input id="searchInput"
    type="text"
    aria-label="Search qualifications"
    placeholder="Search here..."
    class="flex-grow border border-gray-300 rounded-md p-3 focus:outline-none focus:ring-2 focus:ring-blue-500 shadow-sm w-full sm:w-auto" />

  <button id="searchBtn"
    class="bg-blue-600 hover:bg-blue-700 text-white font-semibold py-3 px-6 rounded-md shadow-sm transition w-full sm:w-auto">
    Search
  </button>

  <button id="clearBtn"
    class="bg-gray-300 hover:bg-gray-400 text-gray-700 font-semibold py-3 px-6 rounded-md shadow-sm transition w-full sm:w-auto">
    Clear
  </button>
</div>

<?php if (isset($_GET['error']) && $_GET['error'] === 'duplicate'): ?>
  <div class="alert alert-warning">Schedule conflict: Staff/Teacher already has a schedule at this time.</div>
<?php endif; ?>

      <div class="overflow-x-auto border rounded-lg shadow-sm">
        <table id="searchtable" class="min-w-full divide-y divide-gray-200 text-sm">
          <thead class="bg-blue-600 text-white">
            <tr>
              <th class="px-6 py-3 text-left">Scedule ID</th>
              <th class="px-6 py-3 text-left">Teacher</th>
              <th class="px-6 py-3 text-left">Day</th>
              <th class="px-6 py-3 text-left">Subject</th>
              <th class="px-6 py-3 text-left">Room</th>
              <th class="px-6 py-3 text-left">Time</th>
              <th class="px-6 py-3 text-left">Action</th>
            </tr>
          </thead>
          <tbody id="schedule-tbody" class="divide-y divide-gray-100 bg-white">
          <?php
          include '../includes/db.php';
          $stmt = $pdo->query("
      SELECT schedule.*, staff_teacher.*
      FROM schedule
      INNER JOIN staff_teacher 
          ON schedule.person_id = staff_teacher.id
      WHERE staff_teacher.role IN ('Teacher', 'Staff')
      ORDER BY schedule.schedule_id DESC
    ");
      
      
          $count = 1;
           while ($row = $stmt->fetch()):
         ?>
             <tr>
    <td class="px-6 py-4"><?= htmlspecialchars($row['schedule_id']); ?></td>
    <td class="px-6 py-4"><?= htmlspecialchars($row['staff_teacher_name']); ?></td>
    <td class="px-6 py-4"><?= htmlspecialchars($row['day']); ?></td>
    <td class="px-6 py-4"><?= htmlspecialchars($row['subject']); ?></td>
    <td class="px-6 py-4"><?= htmlspecialchars($row['room']); ?></td>
    <td class="px-6 py-4"><?= htmlspecialchars($row['time_slot']); ?></td>
    <td class="px-6 py-4"> 

   <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#editModal<?= $row['schedule_id']; ?>">
            Edit
        </button>

          <!-- Bootstrap Modal -->
<div class="modal fade" id="editModal<?= $row['schedule_id']; ?>" tabindex="-1" aria-labelledby="editModalLabel<?= $row['schedule_id']; ?>" aria-hidden="true">
  <div class="modal-dialog">
    <form method="POST" action="../action/update_scheduling.php">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="editModalLabel<?= $row['schedule_id']; ?>">Edit Schedule</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <!-- Hidden ID -->
          <input type="hidden" name="id" value="<?= $row['schedule_id']; ?>">

          <div class="mb-3">
            <label class="form-label">Staff/Teacher Name</label>
            <input type="text" class="form-control" name="staff_teacher_name" value="<?= htmlspecialchars($row['staff_teacher_name']); ?>" required>
          </div>
          
          <?php $days = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday']; ?>
<div class="col-md-6">
  <label for="day" class="form-label">Day</label>
  <select id="day" name="day" class="form-select" required>
    <option value="" disabled <?= $row['day'] == '' ? 'selected' : '' ?>>Select day</option>
    <?php foreach ($days as $day): ?>
      <option value="<?= $day ?>" <?= $row['day'] === $day ? 'selected' : '' ?>><?= $day ?></option>
    <?php endforeach; ?>
  </select>
</div>

          <div class="mb-3">
            <label class="form-label">Subject</label>
            <input type="text" class="form-control" name="subject" value="<?= htmlspecialchars($row['subject']); ?>" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Room</label>
            <input type="text" class="form-control" name="room" value="<?= htmlspecialchars($row['room']); ?>" required>
          </div>
         
          <?php
$slots = [
  "08:00 - 09:00", "09:00 - 10:00", "10:00 - 11:00", "11:00 - 12:00",
  "13:00 - 14:00", "14:00 - 15:00", "15:00 - 16:00", "16:00 - 17:00"
];
?>
<div class="col-md-6">
  <label for="time-slot" class="form-label">Time Slot</label>
  <select id="time-slot" name="time_slot" class="form-control" required>
    <option value="" disabled <?= $row['time_slot'] == '' ? 'selected' : '' ?>>Select time slot</option>
    <?php foreach ($slots as $slot): ?>
      <option value="<?= $slot ?>" <?= $row['time_slot'] === $slot ? 'selected' : '' ?>><?= $slot ?></option>
    <?php endforeach; ?>
  </select>
</div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
          <button type="submit" class="btn btn-success">Update</button>
        </div>
      </div>
    </form>
  </div>
</div>


<button class="btn btn-danger btn-sm" 
        data-bs-toggle="modal" 
        data-bs-target="#deleteModal" 
        data-id="<?= $row['schedule_id']; ?>" 
        data-name="<?= htmlspecialchars($row['staff_teacher_name']); ?>">
    Delete
</button>

    </td>
           </tr>
            <?php endwhile; ?>

            
          </tbody>
        </table>
      </div>

      

    </section>
  </main>



<!-- Delete Modal -->
<div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="deleteModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <form id="deleteForm" action="../action/delete_scheduling.php" method="POST">
        <div class="modal-header">
          <h5 class="modal-title" id="deleteModalLabel">Confirm Deletion</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          Are you sure you want to delete this schedule <strong id="deleteName"></strong>?
          <input type="hidden" name="id" id="deleteId">
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
          <button type="submit" class="btn btn-danger">Delete</button>
        </div>
      </form>
    </div>
  </div>
</div>

  <?php include '../includes/footer.php';?>
</body>
</html>

