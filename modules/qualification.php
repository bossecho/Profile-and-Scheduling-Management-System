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
    <title>Qualification Management</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</head>
<body class="bg-gray-50 min-h-screen flex">

<?php include '../includes/sidebar.php';?>

<!-- Content area -->
<main class="flex-1 p-8 bg-gray-50 overflow-auto">

    <!-- Qualification Section -->
    <section id="schedule-panel" aria-labelledby="schedule-tab" class="max-w-7xl mx-auto">
        
        <!-- Page Header -->
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-6">
            <div>
                <h2 class="text-2xl font-bold text-gray-800">👩‍🏫 Staff Qualifications</h2>
                <p class="text-gray-600 text-sm mt-1">Manage and track staff/teacher qualifications</p>
            </div>
            <button class="btn btn-primary btn-sm mt-3 sm:mt-0" data-bs-toggle="modal" data-bs-target="#addQualificationModal">
                ➕ Add Qualification
            </button>
        </div>

        <!-- Add Qualification Modal -->
        <div class="modal fade" id="addQualificationModal" tabindex="-1" aria-labelledby="addQualificationModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <div class="modal-content border-0 shadow-lg">
                    <div class="modal-header bg-primary text-white">
                        <h5 class="modal-title" id="addQualificationModalLabel">📋 Add New Qualification</h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <form action="../action/add_qualification.php" method="POST">
                        <div class="modal-body p-4">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label for="degree" class="form-label fw-semibold">🎓 Degree</label>
                                    <input type="text" class="form-control" id="degree" name="degree" placeholder="e.g. Bachelor of Science" required>
                                </div>
                                <div class="col-md-6">
                                    <label for="certification" class="form-label fw-semibold">📜 Certification</label>
                                    <input type="text" class="form-control" id="certification" name="certification" placeholder="e.g. Teaching License" required>
                                </div>
                                <div class="col-md-6">
                                    <label for="license" class="form-label fw-semibold">🔑 License</label>
                                    <input type="text" class="form-control" id="license" name="license" placeholder="e.g. LIC-2024-001">
                                </div>
                                <div class="col-md-6">
                                    <label for="staff-teacher" class="form-label fw-semibold">👤 Staff / Teacher</label>
                                    <select id="staff-teacher" name="staff-teacher" class="form-control" required>
                                        <option value="" disabled selected>Select staff/teacher</option>
                                        <?php
                                        include '../includes/db.php';
                                        $stmt = $pdo->query("SELECT id, name FROM staff_teacher WHERE role IN ('Teacher', 'Staff') ORDER BY name ASC");
                                        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                                            echo '<option value="' . htmlspecialchars($row['id']) . '">' . htmlspecialchars($row['name']) . '</option>';
                                        }
                                        ?>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer bg-light">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" class="btn btn-primary">💾 Save Qualification</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Error Message -->
        <?php if (isset($_GET['error']) && $_GET['error'] === 'duplicate_field'): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <strong>⚠️ Duplicate Entry:</strong> This staff/teacher already has this qualification recorded.
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <!-- Qualification Cards -->
        <div class="bg-white rounded-2xl shadow-md p-6 mb-8 border border-gray-200">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-bold text-gray-800">📊 Qualification Overview</h3>
                <?php
                    include '../includes/db.php';
                    $count_stmt = $pdo->query("SELECT COUNT(*) as total FROM qualifications q JOIN staff_teacher s ON q.staff_teacher_id = s.id WHERE s.role IN ('Teacher', 'Staff')");
                    $total = $count_stmt->fetch()['total'];
                ?>
                <span class="bg-blue-100 text-blue-800 px-3 py-1 rounded-full text-sm font-semibold">
                    <?= $total ?> Record(s)
                </span>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                <?php
                $stmt = $pdo->query("
                    SELECT 
                        qualifications.degree, 
                        qualifications.certification, 
                        qualifications.license, 
                        qualifications.id as qual_id,
                        staff_teacher.name,
                        staff_teacher.role
                    FROM 
                        qualifications
                    JOIN 
                        staff_teacher ON qualifications.staff_teacher_id = staff_teacher.id
                    WHERE 
                        staff_teacher.role IN ('Teacher', 'Staff')
                    ORDER BY 
                        staff_teacher.name ASC
                ");
                while ($row = $stmt->fetch()):
                ?>
                <div class="bg-gradient-to-br from-indigo-50 to-blue-50 border border-indigo-200 rounded-xl p-5 hover:shadow-lg transition-all duration-300">
                    <div class="flex items-start justify-between">
                        <div>
                            <h4 class="font-bold text-gray-800 text-base"><?= htmlspecialchars($row['name']); ?></h4>
                            <span class="text-xs bg-indigo-200 text-indigo-800 px-2 py-0.5 rounded-full inline-block mt-1">
                                <?= htmlspecialchars($row['role']); ?>
                            </span>
                        </div>
                        <div class="w-10 h-10 bg-indigo-600 text-white rounded-full flex items-center justify-center text-lg font-bold flex-shrink-0">
                            <?= strtoupper(substr($row['name'], 0, 1)); ?>
                        </div>
                    </div>
                    <div class="mt-3 space-y-1 text-sm">
                        <p><span class="font-semibold text-gray-700">🎓 Degree:</span> <span class="text-gray-600"><?= htmlspecialchars($row['degree']); ?></span></p>
                        <p><span class="font-semibold text-gray-700">📜 Certification:</span> <span class="text-gray-600"><?= htmlspecialchars($row['certification']); ?></span></p>
                        <p><span class="font-semibold text-gray-700">🔑 License:</span> <span class="text-gray-600"><?= htmlspecialchars($row['license'] ?: 'Not specified'); ?></span></p>
                    </div>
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
                            aria-label="Search qualifications"
                            placeholder="🔍 Search by name, degree, certification..."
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

        <!-- Qualifications Table -->
        <div class="bg-white rounded-xl shadow-md border border-gray-200 overflow-hidden">
            <div class="overflow-x-auto">
                <table id="searchtable" class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gradient-to-r from-blue-600 to-indigo-600 text-white">
                        <tr>
                            <th class="px-6 py-4 text-left text-xs font-medium uppercase tracking-wider">Qualification ID</th>
                            <th class="px-6 py-4 text-left text-xs font-medium uppercase tracking-wider">Degree</th>
                            <th class="px-6 py-4 text-left text-xs font-medium uppercase tracking-wider">Certification</th>
                            <th class="px-6 py-4 text-left text-xs font-medium uppercase tracking-wider">License</th>
                            <th class="px-6 py-4 text-left text-xs font-medium uppercase tracking-wider">Staff Name</th>
                            <th class="px-6 py-4 text-center text-xs font-medium uppercase tracking-wider">Actions</th>
                        </tr>
                    </thead>
                    <tbody id="schedule-tbody" class="divide-y divide-gray-100 bg-white">
                    <?php
                    $stmt = $pdo->query("
                        SELECT 
                            qualifications.degree, 
                            qualifications.certification, 
                            qualifications.license, 
                            qualifications.id AS qualification_id, 
                            staff_teacher.name AS staff_teacher_name
                        FROM 
                            qualifications
                        JOIN 
                            staff_teacher ON qualifications.staff_teacher_id = staff_teacher.id
                        WHERE 
                            staff_teacher.role IN ('Teacher', 'Staff')
                        ORDER BY 
                            staff_teacher.name ASC
                    ");
                    while ($row = $stmt->fetch()):
                    ?>
                        <tr class="hover:bg-gray-50 transition-colors">
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">#<?= htmlspecialchars($row['qualification_id']); ?></td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700"><?= htmlspecialchars($row['degree']); ?></td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700"><?= htmlspecialchars($row['certification']); ?></td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700"><?= htmlspecialchars($row['license'] ?: '-'); ?></td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700 font-medium"><?= htmlspecialchars($row['staff_teacher_name']); ?></td>
                            <td class="px-6 py-4 whitespace-nowrap text-center">
                                <button class="btn btn-sm btn-outline-primary me-1" onclick='openEditQualificationModal(<?= json_encode($row) ?>)'>
                                    ✏️ Edit
                                </button>
                                <button class="btn btn-sm btn-outline-danger" onclick='openDeleteQualificationModal(<?= json_encode(["id" => $row["qualification_id"], "name" => $row["staff_teacher_name"]]) ?>)'>
                                    🗑️ Delete
                                </button>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Edit Qualification Modal -->
        <div class="modal fade" id="editQualificationModal" tabindex="-1" aria-labelledby="editQualificationModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <div class="modal-content border-0 shadow-lg">
                    <div class="modal-header bg-warning text-dark">
                        <h5 class="modal-title" id="editQualificationModalLabel">✏️ Edit Qualification</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <form id="edit-qualification-form" action="../action/update_qualification.php" method="POST">
                        <div class="modal-body p-4">
                            <input type="hidden" name="qualification_id" id="edit-qualification-id">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label for="edit-degree" class="form-label fw-semibold">🎓 Degree</label>
                                    <input type="text" id="edit-degree" name="degree" class="form-control" required>
                                </div>
                                <div class="col-md-6">
                                    <label for="edit-certification" class="form-label fw-semibold">📜 Certification</label>
                                    <input type="text" id="edit-certification" name="certification" class="form-control" required>
                                </div>
                                <div class="col-md-6">
                                    <label for="edit-license" class="form-label fw-semibold">🔑 License</label>
                                    <input type="text" id="edit-license" name="license" class="form-control">
                                </div>
                                <div class="col-md-6">
                                    <label for="edit-staff-name" class="form-label fw-semibold">👤 Staff/Teacher Name</label>
                                    <input type="text" id="edit-staff-name" name="staff_teacher_name" class="form-control" required>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer bg-light">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" class="btn btn-warning">💾 Save Changes</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Delete Qualification Modal -->
        <div class="modal fade" id="deleteQualificationModal" tabindex="-1" aria-labelledby="deleteQualificationModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content border-0 shadow-lg">
                    <div class="modal-header bg-danger text-white">
                        <h5 class="modal-title" id="deleteQualificationModalLabel">⚠️ Confirm Deletion</h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <form action="../action/delete_qualification.php" method="POST">
                        <div class="modal-body p-4 text-center">
                            <input type="hidden" name="qualification_id" id="delete-qualification-id">
                            <div class="text-6xl mb-3">🗑️</div>
                            <p class="text-gray-700">Are you sure you want to delete the qualification record for:</p>
                            <h5 id="delete-staff-name" class="fw-bold text-danger mt-2"></h5>
                            <p class="text-sm text-gray-500 mt-2">This action cannot be undone.</p>
                        </div>
                        <div class="modal-footer bg-light">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" class="btn btn-danger">Yes, Delete</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

    </section>
</main>

<?php include '../includes/footer.php';?>

</body>
</html>