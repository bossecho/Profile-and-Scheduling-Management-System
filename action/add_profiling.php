<?php
include '../includes/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'];
    $role = $_POST['role'];
    $email = $_POST['email'];
    $contact = $_POST['contact'];
    $department = $_POST['department'];
    $skills = $_POST['skills'];
    $experience = $_POST['experience'];

    try {
        // Check for existing name or email
        $check = $pdo->prepare("SELECT COUNT(*) FROM staff_teacher WHERE name = :name OR email = :email");
        $check->execute([':name' => $name, ':email' => $email]);

        if ($check->fetchColumn() > 0) {
            // Duplicate found — redirect with error
            header("Location: ../modules/profiling.php?error=duplicate");
            exit;
        }

        // No duplicate — insert new record
        $stmt = $pdo->prepare("
            INSERT INTO staff_teacher (name, role, email, contact, department, skills, experience)
            VALUES (:name, :role, :email, :contact, :department, :skills, :experience)
        ");
        
        $stmt->execute([
            ':name' => $name,
            ':role' => $role,
            ':email' => $email,
            ':contact' => $contact,
            ':department' => $department,
            ':skills' => $skills,
            ':experience' => $experience
        ]);

        // Redirect based on role
        if ($role === 'staff') {
            header("Location: ../modules/profiling.php?success=1");
        } else {
            header("Location: ../modules/profiling.php?success=1");
        }
        exit;
    } catch (PDOException $e) {
        echo "Error: " . $e->getMessage();
    }
} else {
    echo "Invalid request.";
}
?>