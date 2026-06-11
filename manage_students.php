<?php
include 'db_connection.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $batch_id = $_POST['batch_id'];
    $student_id = $_POST['student_id'];

    if (isset($_POST['add_student'])) {
        $query = "INSERT INTO batch_students (batch_id, student_id) VALUES (?, ?)";
        $stmt = $conn->prepare($query);
        $stmt->bind_param("ii", $batch_id, $student_id);
        $stmt->execute();

    } elseif (isset($_POST['remove_student'])) {
        $query = "DELETE FROM batch_students WHERE batch_id = ? AND student_id = ?";
        $stmt = $conn->prepare($query);
        $stmt->bind_param("ii", $batch_id, $student_id);
        $stmt->execute();
    }

    header('Location: addRemoveStudent.php?batch_id=' . urlencode($batch_id));
    exit;
}
?>
