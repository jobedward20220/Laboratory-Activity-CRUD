<?php
include 'db_connect.php';

if (isset($_GET['id']) && !empty($_GET['id'])) {
    $id = intval($_GET['id']);
    
    $sql = "DELETE FROM students WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);
    
    if ($stmt->execute()) {
        header('Location: select.php?message=Student deleted successfully!');
    } else {
        header('Location: select.php?message=Error deleting student!');
    }
    exit();
} else {
    header('Location: select.php');
    exit();
}
?>