<?php
// Include your database connection file
include '../includes/db.php';

// Check if the form has been submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get the form data
    $id = $_POST['id'];
    $name = $_POST['name'];
    $role = $_POST['role'];
    $email = $_POST['email'];
    $contact = $_POST['contact'];
    $department = $_POST['department'];
    $skills = $_POST['skills'];
    $experience = $_POST['experience'];

    // Validate data (simple validation, can be extended)
    if (empty($id) || empty($name) || empty($role) || empty($email)) {
        echo "All fields are required!";
        exit();
    }

    // Prepare the SQL query to update the record
    $sql = "UPDATE staff_teacher SET
            name = :name, role = :role, email = :email, contact = :contact, department = :department, skills = :skills, experience = :experience
            WHERE id = :id";

    // Prepare the statement
    if ($stmt = $pdo->prepare($sql)) {
        // Bind parameters
        $stmt->bindParam(':name', $name, PDO::PARAM_STR);
        $stmt->bindParam(':role', $role, PDO::PARAM_STR);
        $stmt->bindParam(':email', $email, PDO::PARAM_STR);
        $stmt->bindParam(':contact', $contact, PDO::PARAM_STR);
        $stmt->bindParam(':department', $department, PDO::PARAM_STR);
        $stmt->bindParam(':skills', $skills, PDO::PARAM_STR);
        $stmt->bindParam(':experience', $experience, PDO::PARAM_STR);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);

        // Execute the statement
        if ($stmt->execute()) {
            // Redirect based on role
            $redirect = (strtolower($role) === 'staff') ? '../modules/profiling.php' : '../modules/profiling.php';
            header("Location: $redirect");
            exit();
        } else {
            echo "Error: " . $stmt->errorInfo()[2];
        }

        $stmt->closeCursor();
    } else {
        echo "Error preparing the statement: " . $pdo->errorInfo()[2];
    }

    $pdo = null;
} else {
    echo "Invalid request.";
    exit();
}
?>