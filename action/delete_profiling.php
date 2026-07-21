<?php
include '../includes/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'];

    if (!empty($id)) {
        // First delete qualifications
        $stmt1 = $pdo->prepare("DELETE FROM qualifications WHERE staff_teacher_id = ?");
        $stmt1->execute([$id]);

        // Then delete the staff/teacher
        $stmt2 = $pdo->prepare("DELETE FROM staff_teacher WHERE id = ?");
        if ($stmt2->execute([$id])) {
            header("Location: ../modules/profiling.php?deleted=success");
            exit();
        } else {
            echo "Error deleting profile.";
        }
    } else {
        echo "Invalid ID.";
    }
} else {
    echo "Invalid request.";
}
?>