<?php
session_start(); // Start session to access user role

// Include database connection
include '../includes/db.php'; // Adjust path as needed

// Enable error reporting (optional for development)
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Sanitize POST data
    $id = $_POST['id'] ?? '';
    $day = $_POST['day'] ?? '';
    $subject = $_POST['subject'] ?? '';
    $room = $_POST['room'] ?? '';
    $time_slot = $_POST['time_slot'] ?? '';

    // Validation
    if (empty($id) ||  empty($day) || empty($subject) || empty($room) || empty($time_slot)) {
        echo "All fields are required!";
        exit;
    }

    // Get the person_id from the schedule table based on the schedule id
    $stmt = $pdo->prepare("SELECT person_id FROM schedule WHERE schedule_id = :id");
    $stmt->execute([':id' => $id]);
    $schedule = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($schedule) {
        $personId = $schedule['person_id'];

        // Query the staff_teacher table to get the role of the person
        $roleStmt = $pdo->prepare("SELECT role FROM staff_teacher WHERE id = :personId");
        $roleStmt->execute([':personId' => $personId]);
        $roleData = $roleStmt->fetch(PDO::FETCH_ASSOC);

        if ($roleData) {
            $role = $roleData['role']; // Get the role (staff or teacher)

            // Update query
            $sql = "UPDATE schedule SET 
                        day = :day,
                        subject = :subject,
                        room = :room,
                        time_slot = :time_slot
                    WHERE schedule_id = :id";

            $stmt = $pdo->prepare($sql);
            $success = $stmt->execute([
                ':day' => $day,
                ':subject' => $subject,
                ':room' => $room,
                ':time_slot' => $time_slot,
                ':id' => $id
            ]);

            // Redirect based on the role
            $redirect = ($role === 'staff') ? '../modules/scheduling.php?success=1' : '../modules/scheduling.php?success=1';
            header("Location: $redirect");
            exit;
        } else {
            echo "Role not found for this person.";
            exit;
        }
    } else {
        echo "Schedule not found.";
        exit;
    }
} else {
    echo "Invalid request.";
    exit;
}