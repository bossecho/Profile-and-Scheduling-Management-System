<?php
include '../includes/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $day = $_POST['day'];
    $subject = $_POST['subject'];
    $room = $_POST['room'];
    $timeSlot = $_POST['time_slot'];

    // Get staff/teacher value and check format
    if (isset($_POST['staff-teacher']) && strpos($_POST['staff-teacher'], '|') !== false) {
        list($personId, $staffTeacherName) = explode('|', $_POST['staff-teacher']);
    } else {
        die("Invalid staff/teacher selection.");
    }

    try {
        // Query role based on person_id
        $roleQuery = $pdo->prepare("SELECT role FROM staff_teacher WHERE id = ?");
        $roleQuery->execute([$personId]);
        $role = $roleQuery->fetchColumn();

        if (!$role) {
            die("Role not found for selected person.");
        }

        // Check for duplicate schedule
        $check = $pdo->prepare("SELECT COUNT(*) FROM schedule 
                                WHERE day = ? AND time_slot = ? AND staff_teacher_name = ?");
        $check->execute([$day, $timeSlot, $staffTeacherName]);

        if ($check->fetchColumn() > 0) {
            $redirect = ($role === 'staff') ? '../modules/scheduling-staff.php?error=duplicate' : '../modules/scheduling.php?error=duplicate';
            header("Location: $redirect");
            exit;
        }

        // Insert new schedule
        $stmt = $pdo->prepare("INSERT INTO schedule (day, subject, room, time_slot, staff_teacher_name, person_id) 
                               VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->execute([$day, $subject, $room, $timeSlot, $staffTeacherName, $personId]);

        $redirect = ($role === 'staff') ? '../modules/scheduling.php?success=1' : '../modules/scheduling.php?success=1';
        header("Location: $redirect");
        exit;
    } catch (PDOException $e) {
        echo "Error saving schedule: " . $e->getMessage();
    }
} else {
    echo "Invalid request.";
}
