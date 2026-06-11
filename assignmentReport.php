<?php
session_start();
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
require './PHPMailer/src/Exception.php';
require './PHPMailer/src/PHPMailer.php';
require './PHPMailer/src/SMTP.php';


include 'db_connection.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'teacher') {
    header('Location: login.php');
    exit;
}

// Assuming $assignment_id is already defined (the ID of the assignment)
$assignment_id = isset($_GET['assignment_id']) ? intval($_GET['assignment_id']) : 0;

// Fetch Teacher Details
$teacher_id = $_SESSION['user_id']; // Get the logged-in teacher's ID

$role = $_SESSION['role'];
$user_id = $_SESSION['user_id'];
$user_name = $_SESSION['name'];

if ($role === 'teacher') {
    // Step 1: Fetch Teacher Details
    $query = "SELECT id, name, profile AS teacher_profile 
              FROM teacher 
              WHERE id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $teacher = $result->fetch_assoc();
        // Ensure keys match the column names from the database
        $teacherDetails = [
            'id' => $teacher['id'],
            'name' => $teacher['name'],
            'profile' => $teacher['teacher_profile']
        ];
    } else {
        // Handle case where no teacher was found
        $error = "No teacher found with this ID.";
    }

    // Step 2: Check if Teacher is Allocated to the Batch of the Assignment
    // First, get the batch ID associated with the assignment
    $query = "SELECT batch_id FROM assignments WHERE id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $assignment_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        $assignment = $result->fetch_assoc();
        $batch_id = $assignment['batch_id'];

        // Now check if the teacher is associated with this batch
        $query = "SELECT COUNT(*) AS isAllocated 
                  FROM batches 
                  WHERE id = ? AND teacher_id = ?";
        $stmt = $conn->prepare($query);
        $stmt->bind_param("ii", $batch_id, $user_id);
        $stmt->execute();
        $result = $stmt->get_result();
        $allocation = $result->fetch_assoc();

        if ($allocation['isAllocated'] == 0) {
            // Teacher is not allocated to this batch
            header('Location: error.php?msg=Access denied. Teacher not allocated to this batch.');
            exit;
        }
    } else {
        // Handle case where assignment does not exist
        header('Location: error.php?msg=Assignment not found.');
        exit;
    }

} else {
    // Handle case where the logged-in user is not a teacher
    header('Location: error.php?msg=Access denied. Not a teacher.');
    exit;
}

// Use the profile from the session or the fetched data
$profile = isset($teacherDetails) ? $teacherDetails['profile'] : null;





// Fetch the batch_id of the assignment

if (!$assignment_id) {
    // If assignment_id is invalid, redirect back to the playlist page
    header('Location: playlist.php');
    exit;
}

// Fetch assignment details
$query = "SELECT assignment_name, deadline FROM assignments WHERE id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param('i', $assignment_id);
$stmt->execute();
$assignment = $stmt->get_result()->fetch_assoc();
$stmt->close();

// Fetch student submissions for this assignment
$query = "SELECT s.name AS student_name, s.profile AS student_profile, sub.id AS submission_id, sub.pdf_path, sub.remark, sub.score, sub.comment
          FROM assignment_submissions sub 
          JOIN student s ON sub.student_id = s.id 
          WHERE sub.assignment_id = ?";

          
$stmt = $conn->prepare($query);
$stmt->bind_param('i', $assignment_id);
$stmt->execute();
$submissions = $stmt->get_result();


if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submission_id'])) {
    $submission_id = intval($_POST['submission_id']);
    $remark = isset($_POST['remark']) ? trim($_POST['remark']) : '';
    $score = isset($_POST['score']) ? intval($_POST['score']) : 0;

    // Validate score
    if ($score >= 0 && $score <= 100) {
        $query = "UPDATE assignment_submissions SET remark = ?, score = ? WHERE id = ?";
        $stmt = $conn->prepare($query);
        $stmt->bind_param('sii', $remark, $score, $submission_id);

        if ($stmt->execute()) {
            $success = "Submission updated successfully!";
            header('Location: AssignmentReport.php?assignment_id=' . urlencode($assignment_id));
            exit;
        } else {
            $error = "Failed to update submission.";
        }
        $stmt->close();
    } else {
        $error = "Invalid score. Please enter a value between 0 and 100.";
    }
}

// Fetch students who haven't submitted the assignment
$query = "SELECT s.id AS student_id, s.name, s.mailid
          FROM student s
          JOIN batch_students bs ON s.id = bs.student_id
          WHERE bs.batch_id = (
            SELECT batch_id FROM assignments WHERE id = ?
          )
          AND s.id NOT IN (
            SELECT student_id FROM assignment_submissions WHERE assignment_id = ?
          )";
$stmt = $conn->prepare($query);
$stmt->bind_param("ii", $assignment_id, $assignment_id);
$stmt->execute();
$pending_students = $stmt->get_result();

// Handle sending email to students who haven't submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['send_message'])) {
    $message = $_POST['message'];
    $successful_sends = 0; // Counter for successful sends
    $failed_sends = 0; // Counter for failed sends

    // Get the email addresses of students who haven't submitted
    while ($student = $pending_students->fetch_assoc()) {
        // Send email to each student
        $mail = new PHPMailer(true);
        
        try {
            $mail->isSMTP();
            $mail->Host = 'smtp.gmail.com';  // Your SMTP host
            $mail->SMTPAuth = true;
            $mail->Username = '';  // Your SMTP username
            $mail->Password = '';  // Your SMTP password
            $mail->SMTPSecure = 'tls';
            $mail->Port = 587;

            $mail->setFrom('', 'Kalpavruksha'); //username
            $mail->addAddress($student['mailid']);  // Use mailid here
            $mail->isHTML(true);

            $mail->Subject = "Kalpavruksha Assignment Reminder: " . htmlspecialchars($assignment['assignment_name'], ENT_QUOTES, 'UTF-8');
            $mail->Body    = nl2br($message); // Convert newlines to <br> tags for HTML email
            
            $mail->send();
            $successful_sends++; // Increment successful sends
        } catch (Exception $e) {
            $failed_sends++; // Increment failed sends
            $error = "Failed to send message to {$student['name']}: " . $mail->ErrorInfo; // Capture the error
        }
    }

    // Success message
    if ($successful_sends > 0) {
        $success = "Message sent successfully to $successful_sends pending students!";
    }
    if ($failed_sends > 0) {
        $error .= " $failed_sends message(s) failed to send.";
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Add Assignment</title>

   <!-- font awesome cdn link  -->
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.2/css/all.min.css">

   <!-- custom css file link  -->
   <link rel="stylesheet" href="css/style.css">

</head>
<body>

<header class="header">
     
   <section class="flex">

   <a href="home.php" class="logo">Kalpa&#127795;</a>

      <form action="search.html" method="post" class="search-form">
         <input type="text" name="search_box" required placeholder="search courses..." maxlength="100">
         <button type="submit" class="fas fa-search"></button>
      </form>

      <div class="icons">
         <div id="menu-btn" class="fas fa-bars"></div>
         <div id="search-btn" class="fas fa-search"></div>
         <div id="user-btn" class="fas fa-user"></div>
         <div id="toggle-btn" class="fas fa-sun"></div>
      </div>

      <div class="profile">
         <img src="<?php echo $profile; ?>" class="image" alt="">
         <h3 class="name"><?php echo $user_name; ?></h3>
         <p class="role"><?php echo $role; ?></p>
         <a href="profile.html" class="btn">view profile</a>
         <div class="flex-btn">
            <a href="logout.php" class="option-btn">Log Out</a>
         </div>
      </div>

   </section>

</header>    

<div class="side-bar">

   <div id="close-btn">
      <i class="fas fa-times"></i>
   </div>

   <div class="profile">
      <img src="<?php echo $profile; ?>" class="image" alt="">
      <h3 class="name"><?php echo $user_name; ?></h3>
      <p class="role"><?php echo $role; ?></p>
      <a href="profile.html" class="btn">view profile</a>
   </div>

   <nav class="navbar">
      <a href="home.php"><i class="fas fa-home"></i><span>home</span></a>
      <a href="about.html"><i class="fas fa-question"></i><span>about</span></a>
      <a href="courses.php"><i class="fas fa-graduation-cap"></i><span>courses</span></a>
      <a href="teachers.php"><i class="fas fa-chalkboard-user"></i><span>teachers</span></a>
      <a href="contact.html"><i class="fas fa-headset"></i><span>contact us</span></a>
   </nav>

</div>



<section class="teachers">

   <h1 class="heading"><?php echo htmlspecialchars($assignment['assignment_name']); ?> Report</h1>
   <p class="heading">Due Date: <?php echo htmlspecialchars($assignment['deadline']); ?></p>

   <div class="box-container">

   <?php while ($submission = $submissions->fetch_assoc()): ?>
      <div class="box">
         <div class="tutor">
            <img src="<?php echo htmlspecialchars($submission['student_profile']); ?>" alt="">
            <div>
               <h3><?php echo htmlspecialchars($submission['student_name']); ?></h3>
               <span><?php echo htmlspecialchars($submission['remark'] ?? 'No remark'); ?> | <?php echo htmlspecialchars($submission['score'] ?? 'Not graded'); ?></span>
            </div>
         </div>
         <span>Comment : <?php echo htmlspecialchars($submission['comment'] ?? 'No Comment' ); ?></span>
        <form method="post" action="">
            <a href="<?php echo htmlspecialchars($submission['pdf_path']); ?>" target="_blank" class="btn">View Submission</a>
            <input type="hidden" name="submission_id" value="<?php echo $submission['submission_id']; ?>">
            <input name="remark" placeholder="Enter remark" class="box1"></input>
            <input type="number" name="score" placeholder="Score" class="box1" value="" min="0" max="100" required>
            <button type="submit" class="btn">Save</button>
         </form>

      </div>
      <?php endwhile; ?>

   </div>

</section>


<section class="about">
    <br><br><br><br><br>
   <h1 class="heading">Not submitted List</h1>
            <?php while ($student = $pending_students->fetch_assoc()): ?>
                <div class="box-container">
                    <div class="box">
                        <i class="fas fa-question"></i>
                            <div>
                                <h3><?php echo htmlspecialchars($student['name']); ?></h3>
                            </div>
                    </div>
                </div>
            <?php endwhile; ?>
        </tbody>
    </table>

<section class="form-container">

    <form method="post" action="">

    <h3>Send Message to Pending Students</h3>

        <textarea class="box" name="message" rows="4" cols="50" placeholder="Enter your message to students..."></textarea><br>
        <button class="btn" type="submit" name="send_message">Send Message</button>

    </form>




<?php
$conn->close();
?>
</section>







<footer class="footer">

   &copy; copyright @ 2024 by <span>saad</span> | all rights reserved!

</footer>

<!-- custom js file link  -->
<script src="js/script.js"></script>
</body>
</html>
