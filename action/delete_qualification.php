<?php
require_once '../includes/db.php'; // Make sure this returns $pdo (PDO instance)

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['qualification_id'])) {
        $id = $_POST['qualification_id'];

        // Prepare and execute the delete statement
        $stmt = $pdo->prepare("DELETE FROM qualifications WHERE id = ?");
        
        if ($stmt->execute([$id])) {
            header("Location: ../modules/qualification.php?status=deleted");
            exit();
        } else {
            header("Location: ../modules/qualification.php?status=error");
            exit();
        }
    } else {
        header("Location: ../modules/qualification.php?status=invalid");
        exit();
    }
} else {
    header("Location: ../modules/qualification.php?status=unauthorized");
    exit();
}
?>