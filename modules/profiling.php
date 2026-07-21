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
    <title>Staff / Teacher Profiling</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link href="https://unpkg.com/boxicons@2.0.9/css/boxicons.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</head>
<body class="bg-gray-50 min-h-screen flex">

<?php include '../includes/sidebar.php';?>

<!-- Content area -->
<main class="flex-1 p-8 bg-gray-50 overflow-auto">
   
    <!-- Profiling Section -->
    <section id="profile-panel" aria-labelledby="profile-tab" class="max-w-7xl mx-auto">
        
        <!-- Page Header -->
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-6">
            <div>
                <h2 class="text-2xl font-bold text-gray-800">👥 Staff / Teacher Profiles</h2>
                <p class="text-gray-600 text-sm mt-1">Manage staff and teacher information</p>
            </div>
            <button type="button" class="btn btn-primary btn-sm mt-3 sm:mt-0" onclick="openModal()">
                ➕ Add Staff/Teacher
            </button>
        </div>

        <!-- Add Profile Modal -->
        <div class="modal fade" id="profileModal" tabindex="-1" aria-labelledby="profileModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-lg">
                <div class="modal-content border-0 shadow-lg">
                    <div class="modal-header bg-primary text-white">
                        <h5 class="modal-title" id="profileModalLabel">📝 Add Staff/Teacher Profile</h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body" style="max-height: 70vh; overflow-y: auto;">
                        <form id="profile-form" action="../action/add_profiling.php" method="POST">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label for="name" class="form-label fw-semibold">👤 Full Name</label>
                                    <input type="text" id="name" name="name" required class="form-control" placeholder="Enter full name" />
                                </div>
                                <div class="col-md-6">
                                    <label for="role" class="form-label fw-semibold">🎯 Role</label>
                                    <select id="role" name="role" required class="form-select">
                                        <option value="" disabled selected>Select role</option>
                                        <option value="Teacher">Teacher</option>
                                        <option value="Staff">Staff</option>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label for="email" class="form-label fw-semibold">📧 Email Address</label>
                                    <input type="email" id="email" name="email" required class="form-control" placeholder="email@example.com" />
                                </div>
                                <div class="col-md-6">
                                    <label for="contact" class="form-label fw-semibold">📱 Contact Number</label>
                                    <input type="text" id="contact" name="contact" class="form-control" placeholder="Enter contact number" />
                                </div>
                                <div class="col-md-12">
                                    <label for="department" class="form-label fw-semibold">🏢 Department</label>
                                    <input type="text" id="department" name="department" class="form-control" placeholder="Enter department" />
                                </div>
                                <div class="col-md-6">
                                    <label for="skills" class="form-label fw-semibold">🛠️ Skills</label>
                                    <textarea id="skills" name="skills" rows="2" class="form-control" placeholder="Enter skills (comma separated)"></textarea>
                                </div>
                                <div class="col-md-6">
                                    <label for="experience" class="form-label fw-semibold">💼 Experience</label>
                                    <textarea id="experience" name="experience" rows="2" class="form-control" placeholder="Enter work experience"></textarea>
                                </div>
                            </div>
                            <div class="mt-4">
                                <button type="submit" class="btn btn-primary w-100">💾 Save Profile</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <!-- Error Message -->
        <?php if (isset($_GET['error']) && $_GET['error'] === 'duplicate'): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <strong>⚠️ Duplicate Entry:</strong> Staff/Teacher with the same name or email already exists.
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <!-- Profile Cards -->
        <div class="bg-white rounded-2xl shadow-md p-6 mb-8 border border-gray-200">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-bold text-gray-800">📊 Staff Overview</h3>
                <?php
                    include '../includes/db.php';
                    $count_stmt = $pdo->query("SELECT COUNT(*) as total FROM staff_teacher WHERE role IN ('Teacher', 'Staff')");
                    $total = $count_stmt->fetch()['total'];
                    $teacher_count = $pdo->query("SELECT COUNT(*) as total FROM staff_teacher WHERE role = 'Teacher'")->fetch()['total'];
                    $staff_count = $pdo->query("SELECT COUNT(*) as total FROM staff_teacher WHERE role = 'Staff'")->fetch()['total'];
                ?>
                <div class="flex gap-2">
                    <span class="bg-blue-100 text-blue-800 px-3 py-1 rounded-full text-sm font-semibold">
                        👨‍🏫 Teachers: <?= $teacher_count ?>
                    </span>
                    <span class="bg-green-100 text-green-800 px-3 py-1 rounded-full text-sm font-semibold">
                        👤 Staff: <?= $staff_count ?>
                    </span>
                    <span class="bg-indigo-100 text-indigo-800 px-3 py-1 rounded-full text-sm font-semibold">
                        Total: <?= $total ?>
                    </span>
                </div>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                <?php
                $stmt = $pdo->query("SELECT * FROM staff_teacher WHERE role IN ('Teacher', 'Staff') ORDER BY id DESC");
                while ($row = $stmt->fetch()):
                    $skills = explode(',', $row['skills']);
                ?>
                <div class="bg-gradient-to-br from-gray-50 to-blue-50 border border-gray-200 rounded-xl p-5 hover:shadow-lg transition-all duration-300 hover:border-blue-400">
                    <div class="flex items-start justify-between">
                        <div class="flex-1">
                            <div class="flex items-center gap-2 mb-1">
                                <h4 class="font-bold text-gray-800 text-base"><?= htmlspecialchars($row['name']); ?></h4>
                                <span class="text-xs px-2 py-0.5 rounded-full <?= $row['role'] == 'Teacher' ? 'bg-blue-100 text-blue-800' : 'bg-green-100 text-green-800'; ?>">
                                    <?= htmlspecialchars($row['role']); ?>
                                </span>
                            </div>
                            <p class="text-sm text-gray-600"><?= htmlspecialchars($row['department'] ?: 'No department'); ?></p>
                        </div>
                        <div class="w-10 h-10 <?= $row['role'] == 'Teacher' ? 'bg-blue-600' : 'bg-green-600'; ?> text-white rounded-full flex items-center justify-center text-lg font-bold flex-shrink-0">
                            <?= strtoupper(substr($row['name'], 0, 1)); ?>
                        </div>
                    </div>
                    
                    <div class="mt-3 space-y-1 text-sm">
                        <p><span class="font-semibold text-gray-700">📧 Email:</span> <span class="text-gray-600 text-xs"><?= htmlspecialchars($row['email']); ?></span></p>
                        <p><span class="font-semibold text-gray-700">📱 Contact:</span> <span class="text-gray-600"><?= htmlspecialchars($row['contact'] ?: 'N/A'); ?></span></p>
                    </div>
                    
                    <?php if (!empty($row['skills'])): ?>
                    <div class="mt-3">
                        <p class="text-xs font-semibold text-gray-700 mb-1">🛠️ Skills</p>
                        <div class="flex flex-wrap gap-1">
                            <?php foreach ($skills as $skill): ?>
                                <?php if (trim($skill)): ?>
                                <span class="bg-blue-100 text-blue-700 px-2 py-0.5 rounded-full text-xs">
                                    <?= htmlspecialchars(trim($skill)); ?>
                                </span>
                                <?php endif; ?>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    <?php endif; ?>
                    
                    <?php if (!empty($row['experience'])): ?>
                    <div class="mt-2">
                        <p class="text-xs font-semibold text-gray-700 mb-0">💼 Experience</p>
                        <p class="text-xs text-gray-600 line-clamp-2"><?= nl2br(htmlspecialchars(substr($row['experience'], 0, 80) . (strlen($row['experience']) > 80 ? '...' : ''))); ?></p>
                    </div>
                    <?php endif; ?>
                </div>
                <?php endwhile; ?>
            </div>
        </div>

        <!-- Search Container -->
        <div class="bg-white rounded-xl shadow-sm p-4 mb-4 border border-gray-200">
            <div class="flex flex-col sm:flex-row gap-3">
                <div class="flex-1">
                    <div class="relative">
                        <input id="searchInput"
                            type="text"
                            aria-label="Search profiles"
                            placeholder="🔍 Search by name, role, department..."
                            class="w-full border border-gray-300 rounded-lg p-3 pl-10 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent" />
                        <span class="absolute left-3 top-3 text-gray-400">🔍</span>
                    </div>
                </div>
                <button id="searchBtn" class="bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-6 rounded-lg transition shadow-sm">
                    Search
                </button>
                <button id="clearBtn" class="bg-gray-200 hover:bg-gray-300 text-gray-700 font-semibold py-2 px-6 rounded-lg transition">
                    Clear
                </button>
            </div>
        </div>

        <!-- Profiles Table -->
        <div class="bg-white rounded-xl shadow-md border border-gray-200 overflow-hidden">
            <div class="overflow-x-auto">
                <table id="searchtable" class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gradient-to-r from-blue-600 to-indigo-600 text-white">
                        <tr>
                            <th class="px-6 py-4 text-left text-xs font-medium uppercase tracking-wider">ID</th>
                            <th class="px-6 py-4 text-left text-xs font-medium uppercase tracking-wider">Name</th>
                            <th class="px-6 py-4 text-left text-xs font-medium uppercase tracking-wider">Role</th>
                            <th class="px-6 py-4 text-left text-xs font-medium uppercase tracking-wider">Department</th>
                            <th class="px-6 py-4 text-center text-xs font-medium uppercase tracking-wider">Actions</th>
                        </tr>
                    </thead>
                    <tbody id="schedule-tbody" class="divide-y divide-gray-100 bg-white">
                        <?php
                        $stmt = $pdo->query("SELECT * FROM staff_teacher WHERE role IN ('Teacher', 'Staff') ORDER BY id DESC");
                        while ($row = $stmt->fetch()):
                        ?>
                        <tr class="hover:bg-gray-50 transition-colors">
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">#<?= htmlspecialchars($row['id']); ?></td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700 font-medium"><?= htmlspecialchars($row['name']); ?></td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="px-2 py-1 text-xs rounded-full <?= $row['role'] == 'Teacher' ? 'bg-blue-100 text-blue-800' : 'bg-green-100 text-green-800'; ?>">
                                    <?= htmlspecialchars($row['role']); ?>
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700"><?= htmlspecialchars($row['department'] ?: '-'); ?></td>
                            <td class="px-6 py-4 whitespace-nowrap text-center">
                                <!-- View Button -->
                                <button type="button" class="btn btn-sm btn-outline-info me-1" data-bs-toggle="modal" data-bs-target="#viewModal<?= $row['id']; ?>">
                                    👁️ View
                                </button>
                                
                                <!-- View Modal -->
                                <div class="modal fade" id="viewModal<?= $row['id']; ?>" tabindex="-1" aria-labelledby="viewModalLabel" aria-hidden="true">
                                    <div class="modal-dialog modal-lg">
                                        <div class="modal-content border-0 shadow-lg">
                                            <div class="modal-header bg-info text-white">
                                                <h5 class="modal-title" id="viewModalLabel">👤 Profile: <?= htmlspecialchars($row['name']); ?></h5>
                                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                                            </div>
                                            <div class="modal-body p-4">
                                                <div class="row g-3">
                                                    <div class="col-md-6">
                                                        <p><strong>👤 Name:</strong> <?= htmlspecialchars($row['name']); ?></p>
                                                        <p><strong>🎯 Role:</strong> <?= htmlspecialchars($row['role']); ?></p>
                                                        <p><strong>📧 Email:</strong> <?= htmlspecialchars($row['email']); ?></p>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <p><strong>📱 Contact:</strong> <?= htmlspecialchars($row['contact'] ?: 'N/A'); ?></p>
                                                        <p><strong>🏢 Department:</strong> <?= htmlspecialchars($row['department'] ?: 'N/A'); ?></p>
                                                    </div>
                                                    <div class="col-12">
                                                        <p><strong>🛠️ Skills:</strong></p>
                                                        <div class="d-flex flex-wrap gap-1">
                                                            <?php 
                                                            $skills = explode(',', $row['skills']);
                                                            foreach ($skills as $skill):
                                                                if (trim($skill)):
                                                            ?>
                                                                <span class="badge bg-primary"><?= htmlspecialchars(trim($skill)); ?></span>
                                                            <?php endif; endforeach; ?>
                                                        </div>
                                                    </div>
                                                    <div class="col-12">
                                                        <p><strong>💼 Experience:</strong></p>
                                                        <div class="bg-light p-3 rounded"><?= nl2br(htmlspecialchars($row['experience'] ?: 'No experience listed')); ?></div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Edit Button -->
                                <a href="#" 
                                   class="btn btn-sm btn-warning me-1 edit-btn"
                                   data-bs-toggle="modal"
                                   data-bs-target="#editModal"
                                   data-id="<?= $row['id']; ?>"
                                   data-name="<?= htmlspecialchars($row['name']); ?>"
                                   data-role="<?= htmlspecialchars($row['role']); ?>"
                                   data-email="<?= htmlspecialchars($row['email']); ?>"
                                   data-contact="<?= htmlspecialchars($row['contact']); ?>"
                                   data-department="<?= htmlspecialchars($row['department']); ?>"
                                   data-skills="<?= htmlspecialchars($row['skills']); ?>"
                                   data-experience="<?= htmlspecialchars($row['experience']); ?>">
                                   ✏️ Edit
                                </a>

                                <!-- Delete Button -->
                                <button class="btn btn-sm btn-danger" onclick="openDeleteModal('<?= addslashes($row['name']) ?>', <?= $row['id'] ?>)">
                                    🗑️ Delete
                                </button>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </section>
</main>

<!-- Edit Modal -->
<div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="editModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header bg-warning text-dark">
                <h5 class="modal-title" id="editModalLabel">✏️ Edit Staff/Teacher Profile</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <form id="edit-profiling-form" action="../action/update_profiling.php" method="POST">
                    <input type="hidden" name="id" id="edit-id" />
                    
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="edit-name" class="form-label fw-semibold">👤 Full Name</label>
                            <input type="text" id="edit-name" name="name" class="form-control" required />
                        </div>
                        <div class="col-md-6">
                            <label for="edit-role" class="form-label fw-semibold">🎯 Role</label>
                            <select id="edit-role" name="role" class="form-select" required>
                                <option value="Teacher">Teacher</option>
                                <option value="Staff">Staff</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label for="edit-email" class="form-label fw-semibold">📧 Email</label>
                            <input type="email" id="edit-email" name="email" class="form-control" required />
                        </div>
                        <div class="col-md-6">
                            <label for="edit-contact" class="form-label fw-semibold">📱 Contact</label>
                            <input type="text" id="edit-contact" name="contact" class="form-control" />
                        </div>
                        <div class="col-md-12">
                            <label for="edit-department" class="form-label fw-semibold">🏢 Department</label>
                            <input type="text" id="edit-department" name="department" class="form-control" />
                        </div>
                        <div class="col-md-6">
                            <label for="edit-skills" class="form-label fw-semibold">🛠️ Skills</label>
                            <textarea id="edit-skills" name="skills" rows="3" class="form-control" placeholder="Comma separated"></textarea>
                        </div>
                        <div class="col-md-6">
                            <label for="edit-experience" class="form-label fw-semibold">💼 Experience</label>
                            <textarea id="edit-experience" name="experience" rows="3" class="form-control" placeholder="Work experience"></textarea>
                        </div>
                    </div>
                    <div class="mt-4">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-warning">💾 Save Changes</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Delete Confirmation Modal -->
<div id="deleteModal" class="modal fade" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title">⚠️ Confirm Deletion</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-center p-4">
                <div class="text-6xl mb-3">🗑️</div>
                <p>Are you sure you want to delete <strong id="deleteName"></strong> (ID: <strong id="deleteProfileID"></strong>)?</p>
                <p class="text-sm text-gray-500">This action cannot be undone.</p>
                <form id="deleteForm" action="../action/delete_profiling.php" method="POST">
                    <input type="hidden" name="id" id="delete-id">
                    <div class="d-flex justify-content-center gap-3 mt-3">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-danger">Yes, Delete</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php';?>

<script>
// Function to open delete modal
function openDeleteModal(name, id) {
    document.getElementById('deleteName').textContent = name;
    document.getElementById('deleteProfileID').textContent = id;
    document.getElementById('delete-id').value = id;
    new bootstrap.Modal(document.getElementById('deleteModal')).show();
}

// Function to open add profile modal
function openModal() {
    new bootstrap.Modal(document.getElementById('profileModal')).show();
}

// Populate edit modal with data
document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('.edit-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            document.getElementById('edit-id').value = this.dataset.id;
            document.getElementById('edit-name').value = this.dataset.name;
            document.getElementById('edit-role').value = this.dataset.role;
            document.getElementById('edit-email').value = this.dataset.email;
            document.getElementById('edit-contact').value = this.dataset.contact;
            document.getElementById('edit-department').value = this.dataset.department;
            document.getElementById('edit-skills').value = this.dataset.skills;
            document.getElementById('edit-experience').value = this.dataset.experience;
        });
    });
});

// Search functionality
document.getElementById('searchBtn').addEventListener('click', function() {
    var input = document.getElementById('searchInput');
    var filter = input.value.toUpperCase();
    var table = document.getElementById('searchtable');
    var tr = table.getElementsByTagName('tr');
    
    for (var i = 1; i < tr.length; i++) {
        var td = tr[i].getElementsByTagName('td');
        var found = false;
        for (var j = 0; j < td.length - 1; j++) {
            if (td[j]) {
                var txtValue = td[j].textContent || td[j].innerText;
                if (txtValue.toUpperCase().indexOf(filter) > -1) {
                    found = true;
                    break;
                }
            }
        }
        tr[i].style.display = found ? '' : 'none';
    }
});

document.getElementById('clearBtn').addEventListener('click', function() {
    document.getElementById('searchInput').value = '';
    document.getElementById('searchBtn').click();
});

document.getElementById('searchInput').addEventListener('keyup', function(e) {
    if (e.key === 'Enter') {
        document.getElementById('searchBtn').click();
    }
});
</script>

</body>
</html>