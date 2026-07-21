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
    <title>User Management</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link href="https://unpkg.com/boxicons@2.0.9/css/boxicons.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</head>
<body class="bg-gray-50 min-h-screen flex">

<?php include '../includes/sidebar.php';?>

<!-- Content area -->
<main class="flex-1 p-8 bg-gray-50 overflow-auto">
   
    <!-- User Management Section -->
    <section id="user-panel" aria-labelledby="user-tab" class="max-w-7xl mx-auto">
        
        <!-- Page Header -->
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-6">
            <div>
                <h2 class="text-2xl font-bold text-gray-800">👥 User Management</h2>
                <p class="text-gray-600 text-sm mt-1">Manage system user accounts and their activity</p>
            </div>
            <?php
                include '../includes/db.php';
                $count_stmt = $pdo->query("SELECT COUNT(*) as total FROM staff_teacher WHERE role IN ('Teacher', 'Staff', 'Admin')");
                $total_users = $count_stmt->fetch()['total'];
            ?>
            <div class="flex gap-2 mt-3 sm:mt-0">
                <span class="bg-blue-100 text-blue-800 px-3 py-1 rounded-full text-sm font-semibold">
                    👥 Total Users: <?= $total_users ?>
                </span>
            </div>
        </div>

        <!-- User Statistics Cards -->
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">
            <?php
                $admin_count = $pdo->query("SELECT COUNT(*) as total FROM staff_teacher WHERE role = 'Admin'")->fetch()['total'];
                $teacher_count = $pdo->query("SELECT COUNT(*) as total FROM staff_teacher WHERE role = 'Teacher'")->fetch()['total'];
                $staff_count = $pdo->query("SELECT COUNT(*) as total FROM staff_teacher WHERE role = 'Staff'")->fetch()['total'];
            ?>
            <div class="bg-gradient-to-r from-purple-500 to-purple-600 rounded-xl p-4 text-white shadow-lg">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-xs opacity-80">Administrators</p>
                        <p class="text-2xl font-bold"><?= $admin_count ?></p>
                    </div>
                    <div class="text-3xl">👑</div>
                </div>
            </div>
            <div class="bg-gradient-to-r from-blue-500 to-blue-600 rounded-xl p-4 text-white shadow-lg">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-xs opacity-80">Teachers</p>
                        <p class="text-2xl font-bold"><?= $teacher_count ?></p>
                    </div>
                    <div class="text-3xl">👨‍🏫</div>
                </div>
            </div>
            <div class="bg-gradient-to-r from-green-500 to-green-600 rounded-xl p-4 text-white shadow-lg">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-xs opacity-80">Staff</p>
                        <p class="text-2xl font-bold"><?= $staff_count ?></p>
                    </div>
                    <div class="text-3xl">👤</div>
                </div>
            </div>
        </div>

        <!-- Search Container -->
        <div class="bg-white rounded-xl shadow-sm p-4 mb-4 border border-gray-200">
            <div class="flex flex-col sm:flex-row gap-3">
                <div class="flex-1">
                    <div class="relative">
                        <input id="searchInput"
                            type="text"
                            aria-label="Search users"
                            placeholder="🔍 Search by name, email, role..."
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

        <!-- Users Table -->
        <div class="bg-white rounded-xl shadow-md border border-gray-200 overflow-hidden">
            <div class="overflow-x-auto">
                <table id="searchtable" class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gradient-to-r from-blue-600 to-indigo-600 text-white">
                        <tr>
                            <th class="px-6 py-4 text-left text-xs font-medium uppercase tracking-wider">ID</th>
                            <th class="px-6 py-4 text-left text-xs font-medium uppercase tracking-wider">User</th>
                            <th class="px-6 py-4 text-left text-xs font-medium uppercase tracking-wider">Email</th>
                            <th class="px-6 py-4 text-left text-xs font-medium uppercase tracking-wider">Role</th>
                            <th class="px-6 py-4 text-left text-xs font-medium uppercase tracking-wider">Last Activity</th>
                            <th class="px-6 py-4 text-center text-xs font-medium uppercase tracking-wider">Actions</th>
                        </tr>
                    </thead>
                    <tbody id="schedule-tbody" class="divide-y divide-gray-100 bg-white">
                        <?php
                        include '../includes/db.php';
                        $stmt = $pdo->query("
                            SELECT 
                                st.*, 
                                ll.action AS last_action, 
                                ll.timestamp AS last_timestamp, 
                                ll.ip_address, 
                                ll.user_agent
                            FROM 
                                staff_teacher st
                            LEFT JOIN (
                                SELECT user_id, action, timestamp, ip_address, user_agent
                                FROM login_logs
                                WHERE (user_id, timestamp) IN (
                                    SELECT user_id, MAX(timestamp)
                                    FROM login_logs
                                    GROUP BY user_id
                                )
                            ) ll ON st.id = ll.user_id
                            WHERE st.role IN ('Teacher', 'Staff', 'Admin')
                            ORDER BY st.id DESC
                        ");
                        while ($row = $stmt->fetch()):
                        ?>
                        <tr class="hover:bg-gray-50 transition-colors">
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">#<?= htmlspecialchars($row['id']); ?></td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center">
                                    <div class="w-8 h-8 rounded-full <?= $row['role'] == 'Admin' ? 'bg-purple-600' : ($row['role'] == 'Teacher' ? 'bg-blue-600' : 'bg-green-600'); ?> text-white flex items-center justify-center text-sm font-bold">
                                        <?= strtoupper(substr($row['name'], 0, 1)); ?>
                                    </div>
                                    <div class="ml-3">
                                        <p class="text-sm font-medium text-gray-900"><?= htmlspecialchars($row['name']); ?></p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">
                                <a href="mailto:<?= htmlspecialchars($row['email']); ?>" class="hover:text-blue-600">
                                    <?= htmlspecialchars($row['email']); ?>
                                </a>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="px-2 py-1 text-xs rounded-full <?= 
                                    $row['role'] == 'Admin' ? 'bg-purple-100 text-purple-800' : 
                                    ($row['role'] == 'Teacher' ? 'bg-blue-100 text-blue-800' : 'bg-green-100 text-green-800'); 
                                ?>">
                                    <?= htmlspecialchars($row['role']); ?>
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center">
                                    <span class="w-2 h-2 <?= $row['last_action'] ? 'bg-green-500' : 'bg-gray-300'; ?> rounded-full mr-2"></span>
                                    <span class="text-xs text-gray-500">
                                        <?php if ($row['last_action']): ?>
                                            <?= htmlspecialchars($row['last_action']); ?><br>
                                            <span class="text-gray-400"><?= date('M d, Y H:i', strtotime($row['last_timestamp'])); ?></span>
                                        <?php else: ?>
                                            <span class="text-gray-400">Never logged in</span>
                                        <?php endif; ?>
                                    </span>
                                </div>
                            </td>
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
                                                <h5 class="modal-title" id="viewModalLabel">👤 User Details: <?= htmlspecialchars($row['name']); ?></h5>
                                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                                            </div>
                                            <div class="modal-body p-4">
                                                <div class="row g-3">
                                                    <div class="col-md-6">
                                                        <p><strong>👤 Name:</strong> <?= htmlspecialchars($row['name']); ?></p>
                                                        <p><strong>📧 Email:</strong> <?= htmlspecialchars($row['email']); ?></p>
                                                        <p><strong>🎯 Role:</strong> <?= htmlspecialchars($row['role']); ?></p>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <p><strong>🔐 Password:</strong> <span class="text-muted">••••••••</span></p>
                                                        <p><strong>🔄 Last Action:</strong> <?= htmlspecialchars($row['last_action'] ?: 'N/A'); ?></p>
                                                        <p><strong>🕐 Last Timestamp:</strong> <?= htmlspecialchars($row['last_timestamp'] ?: 'N/A'); ?></p>
                                                    </div>
                                                    <?php if ($row['ip_address']): ?>
                                                    <div class="col-12">
                                                        <p><strong>🌐 IP Address:</strong> <?= htmlspecialchars($row['ip_address']); ?></p>
                                                        <p><strong>📱 User Agent:</strong> <span class="text-xs text-muted"><?= htmlspecialchars($row['user_agent']); ?></span></p>
                                                    </div>
                                                    <?php endif; ?>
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
                                   class="btn btn-sm btn-warning edit-btn"
                                   data-bs-toggle="modal"
                                   data-bs-target="#editModal"
                                   data-id="<?= $row['id']; ?>"
                                   data-email="<?= htmlspecialchars($row['email']); ?>"
                                   data-password="<?= htmlspecialchars($row['password']); ?>">
                                   ✏️ Edit
                                </a>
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
                <h5 class="modal-title" id="editModalLabel">✏️ Edit User Account</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <form id="edit-form" action="../action/update_account.php" method="POST">
                    <input type="hidden" name="id" id="edit-id" />
                    
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="edit-email" class="form-label fw-semibold">📧 Email Address</label>
                            <input type="email" id="edit-email" name="email" class="form-control" required />
                            <div class="form-text">Changing email will affect login credentials.</div>
                        </div>
                        <div class="col-md-6">
                            <label for="edit-password" class="form-label fw-semibold">🔐 New Password</label>
                            <input type="password" id="edit-password" name="password" class="form-control" placeholder="Enter new password" />
                            <div class="form-text">Leave blank to keep current password.</div>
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

<?php include '../includes/footer.php';?>

<script>
// Populate edit modal with data
document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('.edit-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            document.getElementById('edit-id').value = this.dataset.id;
            document.getElementById('edit-email').value = this.dataset.email;
            document.getElementById('edit-password').value = '';
            document.getElementById('edit-password').placeholder = 'Enter new password (optional)';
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