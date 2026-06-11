<?php
include 'db_connection.php';

// Check if the request method is POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Retrieve form data
    $batch_id = $_POST['batch_id'];
    $teacher_id = $_POST['teacher_id'];

    // Validate the inputs
    if (!empty($batch_id) && !empty($teacher_id)) {
        // Prepare the SQL query to update the teacher
        $query = "UPDATE batches SET teacher_id = ? WHERE id = ?";
        $stmt = $conn->prepare($query);

        if ($stmt) {
            // Bind parameters and execute the statement
            $stmt->bind_param("ii", $teacher_id, $batch_id);
            $stmt->execute();
            $stmt->close();

            // Redirect to the page where you display batches or confirmation
            header('Location: addRemoveStudent.php?batch_id=' . urlencode($batch_id));
            exit;
        } else {
            // Handle prepare statement error
            echo "Error preparing statement: " . $conn->error;
        }
    } else {
        // Handle case where batch_id or teacher_id is missing
        echo "Batch ID or Teacher ID is missing.";
    }
} else {
    // Handle case where request method is not POST
    echo "Invalid request method.";
}

// Close the database connection
$conn->close();
?>
