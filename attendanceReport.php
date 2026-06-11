<?php 
session_start();
require_once 'db_connection.php'; // Include your database connection

// Check if the teacher is logged in
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'teacher') {
    header('Location: login.php'); // Redirect to login if not logged in as a teacher
    exit();
}

$teacher_id = $_SESSION['user_id']; // Get the logged-in teacher's ID
$success = '';
$error = '';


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

// Check if batch_id is passed through URL
if (isset($_GET['batch_id'])) {
    $batch_id = $_GET['batch_id'];

    // Check if this teacher is allowed to view this batch
    $batchCheckQuery = "SELECT id, title FROM batches WHERE id = ? AND teacher_id = ?";
    $batchCheckStmt = $conn->prepare($batchCheckQuery);
    $batchCheckStmt->bind_param("ii", $batch_id, $teacher_id);
    $batchCheckStmt->execute();
    $batchCheckResult = $batchCheckStmt->get_result();

    if ($batchCheckResult->num_rows === 0) {
        // If the teacher is not assigned to the batch
        $error = "You are not authorized to view attendance for this batch.";
    } else {
        // Fetch the batch name for display purposes
        $batch = $batchCheckResult->fetch_assoc();
        $batch_name = $batch['title'];

        // Check if a date has been selected
        $attendance_records = [];
        if (isset($_POST['attendance_date'])) {
            $attendance_date = $_POST['attendance_date'];

            // Fetch the attendance records for the selected batch and date
            $attendanceQuery = "
                SELECT s.name AS student_name, s.profile, a.status 
                FROM student s 
                JOIN batch_students bs ON s.id = bs.student_id 
                LEFT JOIN attendance a ON s.id = a.student_id AND a.batch_id = bs.batch_id AND a.attendance_date = ? 
                WHERE bs.batch_id = ?";
            $attendanceStmt = $conn->prepare($attendanceQuery);
            $attendanceStmt->bind_param('si', $attendance_date, $batch_id);
            $attendanceStmt->execute();
            $attendanceResult = $attendanceStmt->get_result();

            while ($record = $attendanceResult->fetch_assoc()) {
                $attendance_records[] = $record;
            }
        }
    }
} else {
    $error = "Batch ID not provided.";
}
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
      <a href="profile.html" class="btn">View Profile</a>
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

<h1 class="heading">Attendance Report : <?php echo htmlspecialchars($batch_name ?? 'Unknown'); ?></h1>

<?php if (!empty($success)) : ?>
    <h6 class="heading" style="color: green;"><?php echo htmlspecialchars($success); ?></h6>
<?php endif; ?>

<?php if (!empty($error)) : ?>
    <h6 class="heading" style="color: red;"><?php echo htmlspecialchars($error); ?></h6>
<?php endif; ?>

<?php if (isset($batch_id) && empty($error)) : ?>

    <form action="attendanceReport.php?batch_id=<?php echo $batch_id; ?>" method="POST">
        
    <div class="form-group">


    </div>
        <h3 for="attendance_date" class="heading">Select Date:</h3>
        <input type="date" name="attendance_date" id="attendance_date" required class="btn">
        <button type="submit" class="btn">View Attendance</button>
    </form>

    <?php if (!empty($attendance_records)) : ?>
        <?php foreach ($attendance_records as $record) : ?>
            <div class="box-container">
                <div class="box">
                    <i class="fas fa-user-graduate"></i>
                    <div>
                        <h3><?php echo htmlspecialchars($record['student_name']); ?></h3>
                        <h3><?php echo htmlspecialchars($record['status'] ?? 'Absent'); ?></h3>
                    </div>
                </div>
            </div>

                <?php endforeach; ?>
    <?php elseif (isset($attendance_date)) : ?>
        <p>No attendance records found for this date.</p>
    <?php endif; ?>
<?php endif; ?>



<footer class="footer">

   &copy; copyright @ 2024 by <span>saad</span> | all rights reserved!

</footer>

<!-- custom js file link  -->
<script src="js/script.js"></script>

</body>
</html>
