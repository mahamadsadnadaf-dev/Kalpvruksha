<?php
session_start();
require 'db_connection.php'; // Add your database connection

// Check if the user is a teacher
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'teacher') {
    header('Location: error.php?msg=Access denied. Only teachers can access this page.');
    exit;
}

$batch_id = isset($_GET['batch_id']) ? (int)$_GET['batch_id'] : null;
$teacher_id = $_SESSION['user_id']; // Get the logged-in teacher's ID
$success = $error = '';

$role = $_SESSION['role'];
$user_id = $_SESSION['user_id'];
$user_name = $_SESSION['name'];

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

    $profile = isset($teacherDetails) ? $teacherDetails['profile'] : null;

// Handle attendance submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $date = $_POST['date'];
    $attendance = $_POST['attendance'];

    // Check if attendance for the selected date has already been submitted
    $check_query = "SELECT COUNT(*) FROM attendance WHERE batch_id = ? AND attendance_date = ?";
    $check_stmt = $conn->prepare($check_query);
    $check_stmt->bind_param('is', $batch_id, $date);
    $check_stmt->execute();
    $check_stmt->bind_result($attendance_exists);
    $check_stmt->fetch();
    $check_stmt->close();

    if ($attendance_exists > 0) {
        $error = "Attendance for this date has already been marked.";
    } else {
        // Insert attendance for each student
        foreach ($attendance as $student_id => $status) {
            $insert_query = "INSERT INTO attendance (student_id, batch_id, attendance_date, status) VALUES (?, ?, ?, ?)";
            $insert_stmt = $conn->prepare($insert_query);
            $insert_stmt->bind_param('iiss', $student_id, $batch_id, $date, $status);
            $insert_stmt->execute();
        }
        $success = "Attendance marked successfully!";
    }
}

// Fetch students in the batch
$query = "SELECT s.id AS student_id, s.name AS student_name 
          FROM student s
          JOIN batch_students bs ON s.id = bs.student_id
          WHERE bs.batch_id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param('i', $batch_id);
$stmt->execute();
$students = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Edit Batch</title>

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
         <a href="profile.php" class="btn">view profile</a>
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
      <a href="profile.php" class="btn">View Profile</a>
   </div>

   <nav class="navbar">
      <a href="home.php"><i class="fas fa-home"></i><span>home</span></a>
      <a href="about.html"><i class="fas fa-question"></i><span>about</span></a>
      <a href="courses.php"><i class="fas fa-graduation-cap"></i><span>courses</span></a>
      <a href="teachers.php"><i class="fas fa-chalkboard-user"></i><span>teachers</span></a>
      <a href="contact.html"><i class="fas fa-headset"></i><span>contact us</span></a>
   </nav>

</div>


</section>    

<section class="about">

    <h1 class="heading">Mark Attendance</h1>

    <?php if ($success): ?>
        <h6 class="heading"><?php echo $success; ?></h6>
    <?php endif; ?>

    <?php if ($error): ?>
        <h6 class="heading"><?php echo $error; ?></h6>
    <?php endif; ?>

    <form method="POST" action="">
        
        <div class="form-group">
            <h3 for="date" class="heading">Select Date:</h3>
            <input class="btn" type="date" name="date" required>
        </div>

        <?php while ($student = $students->fetch_assoc()): ?>
            <div class="box-container">
                <div class="box">
                    <i class="fas fa-user-graduate"></i>
                    <div>
                        <h3><?php echo htmlspecialchars($student['student_name']); ?></h3>
                    </div>

                    <!-- Custom Radio Button for Attendance Marking -->
                    <div class="radio-input">
                        <!-- Present Option -->
                        <input type="radio" id="present_<?php echo $student['student_id']; ?>" name="attendance[<?php echo $student['student_id']; ?>]" value="Present" required>
                        <label for="present_<?php echo $student['student_id']; ?>">
                            <div class="text">
                                <span class="circle"></span>
                                Present
                            </div>
                        </label>

                        <!-- Absent Option -->
                        <input type="radio" id="absent_<?php echo $student['student_id']; ?>" name="attendance[<?php echo $student['student_id']; ?>]" value="Absent" required>
                        <label for="absent_<?php echo $student['student_id']; ?>">
                            <div class="text">
                                <span class="circle"></span>
                                Absent
                            </div>
                        </label>
                    </div>
                </div>
            </div>
        <?php endwhile; ?>

        <button type="submit" class="btn">Submit Attendance</button>
    </form>
</section>

<?php
// Close statement and connection
$stmt->close();
$conn->close();
?>








<footer class="footer">

   &copy; copyright @ 2024 by <span>saad</span> | all rights reserved!

</footer>

<!-- custom js file link  -->
<script src="js/script.js"></script>

</body>
</html>
