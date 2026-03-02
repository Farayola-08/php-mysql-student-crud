<?php
include 'db.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) {
    header('Location: index.php?error=' . urlencode('Invalid student ID.'));
    exit;
}

$stmt = $conn->prepare("DELETE FROM students WHERE id = ?");
if ($stmt) {
    $stmt->bind_param('i', $id);
    if ($stmt->execute()) {
        $stmt->close();
        header('Location: index.php?message=' . urlencode('Student deleted.'));
        exit;
    } else {
        $err = 'Error deleting student: ' . $stmt->error;
        $stmt->close();
        header('Location: index.php?error=' . urlencode($err));
        exit;
    }
} else {
    header('Location: index.php?error=' . urlencode('Database error: ' . $conn->error));
    exit;
}
