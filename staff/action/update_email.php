<?php
include '../includes/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'];
    $email = $_POST['email'];

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo "<script>alert('Invalid email format');</script>";
        echo "<script>window.history.back();</script>";
        exit();
    }

    $stmt = $pdo->prepare("UPDATE staff_teacher SET email = :email WHERE id = :id");
    $stmt->bindParam(':email', $email);
    $stmt->bindParam(':id', $id);

    if ($stmt->execute()) {
        echo "<script>alert('Email updated successfully!');</script>";
        echo "<script>window.location.href='../account.php';</script>";
    } else {
        echo "<script>alert('Error updating email.');</script>";
    }
}
?>
