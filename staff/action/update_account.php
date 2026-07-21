<?php
include '../includes/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'];
    $email = $_POST['email'];
    $newPassword = $_POST['password'];
    $confirmPassword = $_POST['confirm_password'];

    // Validate email
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        die("Invalid email format");
    }

    // Validate password match
    if ($newPassword !== $confirmPassword) {
        echo "<script>alert('Passwords do not match.');</script>";
        echo "<script>window.history.back();</script>";
        exit();
    }

    // Update query
    $stmt = $pdo->prepare("UPDATE staff_teacher SET email = :email, password = :password WHERE id = :id");

    $stmt->bindParam(':email', $email);
    $stmt->bindParam(':password', $newPassword);  // not hashed as requested
    $stmt->bindParam(':id', $id);

    if ($stmt->execute()) {
        echo "<script>alert('Profile updated successfully!');</script>";
        echo "<script>window.location.href='../account.php';</script>";
    } else {
        echo "<script>alert('Error updating profile. Please try again.');</script>";
    }
}
?>
