<?php
include '../includes/db.php';

// Check if the form is submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get data from the form
    $id = $_POST['id'];
    $email = $_POST['email'];
    $password = $_POST['password'];

    // Validate the data
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        die("Invalid email format");
    }

    // Prepare the SQL query to update the staff_teacher table
    $stmt = $pdo->prepare("UPDATE staff_teacher SET email = :email, password = :password WHERE id = :id");

    // Bind the parameters
    $stmt->bindParam(':email', $email);
    $stmt->bindParam(':password', $password);
    $stmt->bindParam(':id', $id);

    // Execute the update
    if ($stmt->execute()) {
        // Success, redirect back to the page (or wherever you need)
        echo "<script>alert('Profile updated successfully!');</script>";
        echo "<script>window.location.href='../modules/user_accounts.php';</script>";
    } else {
        // Error, display message
        echo "<script>alert('Error updating profile. Please try again.');</script>";
    }
}
?>
