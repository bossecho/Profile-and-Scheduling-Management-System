<?php
// Include your database connection
require_once '../includes/db.php';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // Collect and sanitize inputs
    $degree = isset($_POST['degree']) ? trim($_POST['degree']) : '';
    $certification = isset($_POST['certification']) ? trim($_POST['certification']) : '';
    $license = isset($_POST['license']) ? trim($_POST['license']) : '';
    $staffTeacherId = isset($_POST['staff-teacher']) ? $_POST['staff-teacher'] : '';

    // Ensure all required fields are filled
    if (empty($degree) || empty($certification) || empty($license) || empty($staffTeacherId)) {
        header("Location: ../modules/qualification.php?error=missing_fields");
        exit;
    }

    try {
        // Check if the staff/teacher exists and get their role
        $stmt = $pdo->prepare("SELECT id, role FROM staff_teacher WHERE id = ?");
        $stmt->execute([$staffTeacherId]);
        $staffTeacher = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$staffTeacher) {
            throw new Exception("Staff/Teacher not found.");
        }

        // Check for any duplicate field (degree, certification, license) for the same staff/teacher
        $duplicateCheck = $pdo->prepare("
            SELECT * FROM qualifications
            WHERE staff_teacher_id = ?
            AND (degree = ? OR certification = ? OR license = ?)
        ");
        $duplicateCheck->execute([$staffTeacherId, $degree, $certification, $license]);

        if ($duplicateCheck->fetch()) {
            header("Location: ../modules/qualification.php?error=duplicate_field");
            exit;
        }

        // Insert new qualification
        $insert = $pdo->prepare("
            INSERT INTO qualifications (staff_teacher_id, degree, certification, license)
            VALUES (?, ?, ?, ?)
        ");
        $insert->execute([$staffTeacherId, $degree, $certification, $license]);

        // Redirect to success page
        header("Location: ../modules/qualification.php?success=1");
        exit;

    } catch (Exception $e) {
        echo "Error: " . $e->getMessage();
        exit;
    }
} else {
    echo "Invalid request method.";
    exit;
}
?>
