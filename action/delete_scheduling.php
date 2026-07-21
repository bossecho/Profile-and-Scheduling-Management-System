<?php
include '../includes/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'];

    if (!empty($id)) {
        // First, get the person_id from the schedule to check the role
        $roleQuery = $pdo->prepare("SELECT person_id FROM schedule WHERE schedule_id = ?");
        $roleQuery->execute([$id]);
        $personId = $roleQuery->fetchColumn();

        if (!$personId) {
            echo "Schedule not found.";
            exit;
        }

        // Query the role of the staff/teacher based on person_id
        $roleQuery = $pdo->prepare("SELECT role FROM staff_teacher WHERE id = ?");
        $roleQuery->execute([$personId]);
        $role = $roleQuery->fetchColumn();

        if (!$role) {
            echo "Role not found for the person associated with this schedule.";
            exit;
        }

        // Proceed with the delete operation
        $sql = "DELETE FROM schedule WHERE schedule_id = :id";
        $stmt = $pdo->prepare($sql);

        if ($stmt->execute([':id' => $id])) {
            // Redirect based on role after deletion
            $redirect = ($role === 'staff') ? '../modules/scheduling-staff.php?status=deleted' : '../modules/scheduling.php?status=deleted';
            header("Location: $redirect");
            exit;
        } else {
            echo "Failed to delete record.";
        }
    } else {
        echo "Invalid ID.";
    }
} else {
    echo "Invalid request.";
}
?>