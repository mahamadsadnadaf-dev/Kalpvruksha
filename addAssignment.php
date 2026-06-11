<?php
session_start();
include 'db_connection.php'; // Your database connection file

// Check if the teacher is logged in and has access
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'teacher') {
    header('Location: login.php');
    exit;
}

// New code 
$batch_id = isset($_GET['batch_id']) ? intval($_GET['batch_id']) : 0;
$teacher_id = $_SESSION['user_id']; // Get the logged-in teacher's ID

$role = $_SESSION['role'];
$user_id = $_SESSION['user_id'];
$user_name = $_SESSION['name'];

$query = "SELECT * FROM teacher WHERE id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param('i', $user_id);
$stmt->execute();
$result = $stmt->get_result();

if($result->num_rows > 0){
   $user_details = $result->fetch_assoc();

   $user_id = $_SESSION['user_id'];
   $batch_id = isset($_GET['batch_id']) ? intval($_GET['batch_id']) : 0;

   if ($batch_id > 0) {
      
      $query = "SELECT COUNT(*) AS count
                FROM batches
                WHERE teacher_id = ? AND id = ?";
  
      $stmt = $conn->prepare($query);
      $stmt->bind_param("ii", $user_id, $batch_id);
      $stmt->execute();
      $result = $stmt->get_result();
      $row = $result->fetch_assoc();
  
      if ($row['count'] > 0) {
         if ($batch_id > 0) {

            $query = "SELECT b.id, b.title, b.description, b.thumbnail, b.date_created, 
                              t.id AS teacher_id, t.name AS teacher_name, t.profile AS teacher_profile 
                       FROM batches b 
                       JOIN teacher t ON b.teacher_id = t.id 
                       WHERE b.id = ?";
             
             $stmt = $conn->prepare($query);
             $stmt->bind_param("i", $batch_id);
             $stmt->execute();
             $result = $stmt->get_result();
         
             if ($result->num_rows > 0) {
                 $batch = $result->fetch_assoc();
                 $teacher = [
                     'id' => $batch['teacher_id'],
                     'name' => $batch['teacher_name'],
                     'profile' => $batch['teacher_profile']
                 ];
             } else {
                  header('Location: courses.php'); 
                  exit;
             }
         } else {
               header('Location: courses.php'); 
               exit;
         }
      } else {
          echo "<p>You are not allocated to this batch.</p>";
      }
  
      $stmt->close();
  } else {
      echo "<p>Invalid batch ID.</p>";
  }

}
else{
   header('Location: login.php'); 
   exit;
}

$profile = $user_details['profile'];


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $assignment_name = $_POST['assignment_name'];
    $deadline = $_POST['deadline'];

    // Check if a file is uploaded
    if (isset($_FILES['assignment_pdf']) && $_FILES['assignment_pdf']['error'] == 0) {
        $file_tmp = $_FILES['assignment_pdf']['tmp_name'];
        $file_name = $_FILES['assignment_pdf']['name'];
        $file_ext = pathinfo($file_name, PATHINFO_EXTENSION);

        // Create a unique name for the PDF
        $unique_name = uniqid('assignment_', true) . '.' . $file_ext;
        $upload_dir = 'uploads/assignments/';
        $upload_path = $upload_dir . $unique_name;

        // Create directory if it doesn't exist
        if (!file_exists($upload_dir)) {
            mkdir($upload_dir, 0777, true);
        }

        // Move uploaded file to the server directory
        if (move_uploaded_file($file_tmp, $upload_path)) {
            // Insert the assignment into the database
            $query = "INSERT INTO assignments (batch_id, teacher_id, assignment_name, assignment_pdf, deadline) VALUES (?, ?, ?, ?, ?)";
            $stmt = $conn->prepare($query);
            $stmt->bind_param("iisss", $batch_id, $teacher_id, $assignment_name, $unique_name, $deadline);
            if ($stmt->execute()) {
                echo "<script>window.location.href='playlist.php?batch_id=$batch_id';</script>";
            } else {
                echo "<script>alert('Failed to add assignment');</script>";
            }
        } else {
            echo "<script>alert('Failed to upload file');</script>";
        }
    } else {
        echo "<script>alert('Please upload a PDF file');</script>";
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



<section class="form-container">

    <form action="addAssignment.php?batch_id=<?php echo urlencode($batch_id); ?>" method="post" enctype="multipart/form-data">

    <h3>Add Assignment</h3>

        <p for="assignment_name">Assignment Name:</p>
        <input type="text" name="assignment_name" id="assignment_name" required class="box">

        <p for="assignment_pdf">Upload Assignment PDF:</p>
        <input type="file" name="assignment_pdf" id="assignment_pdf" accept=".pdf" required class="box">

        <p for="deadline">Assignment Deadline:</p>
        <input type="date" name="deadline" id="deadline" required class="box">

        <input type="submit" value="Add Assignment"class="btn">

    </form>
</section>









<footer class="footer">

   &copy; copyright @ 2024 by <span>saad</span> | all rights reserved!

</footer>

<!-- custom js file link  -->
<script src="js/script.js"></script>


</body>
</html>
