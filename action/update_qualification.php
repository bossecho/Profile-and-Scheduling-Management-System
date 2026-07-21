<?php
// Assuming you've already established a connection to your database
include('../includes/db.php');

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // Get and sanitize input values
    $qualification_id = intval($_POST['qualification_id']);
    $degree = trim($_POST['degree']);
    $certification = trim($_POST['certification']);
    $license = trim($_POST['license']);
   

    try {
        // Prepare the SQL statement
        $stmt = $pdo->prepare("UPDATE qualifications 
            SET degree = :degree, certification = :certification, license = :license
            WHERE id = :qualification_id");

        // Bind parameters and execute
        $stmt->execute([
            ':degree' => $degree,
            ':certification' => $certification,
            ':license' => $license,
            ':qualification_id' => $qualification_id
        ]);

        // Redirect with success message
        header("Location: ../modules/qualification.php?update=success");
        exit();
    } catch (PDOException $e) {
        // Error handling
        echo "Update failed: " . $e->getMessage();
    }
} else {
    // Redirect if not a POST request
    header("Location: ../modules/qualification.php");
    exit();
}
?>