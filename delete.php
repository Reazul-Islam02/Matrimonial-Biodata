<?php
include 'config.php';

if (isset($_GET['id']) && !empty($_GET['id'])) {
    $id = $_GET['id'];

    // Get the photo path before deleting record
    $stmt = $conn->prepare("SELECT photo FROM biodata WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $data = $result->fetch_assoc();
    $stmt->close();

    // Delete memory photo file if it exists
    if ($data && $data['photo'] && file_exists($data['photo'])) {
        unlink($data['photo']);
    }

    // Delete record from database
    $stmt_del = $conn->prepare("DELETE FROM biodata WHERE id = ?");
    $stmt_del->bind_param("i", $id);
    
    if ($stmt_del->execute()) {
        header("Location: index.php?success=3");
        exit();
    } else {
        echo "Error deleting record: " . $conn->error;
    }

    $stmt_del->close();
}

$conn->close();
?>
