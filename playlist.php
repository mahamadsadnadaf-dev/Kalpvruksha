<?php
session_start(); 
include('db_connection.php'); 

if(!isset($_SESSION['user_id']) || !isset($_SESSION['name']) || !isset($_SESSION['role'])  ){

   header('Location: login.php'); 
    exit;
}

if($_SESSION['role'] == "student")
{
   $role = $_SESSION['role'];
   $user_id = $_SESSION['user_id'];
   $user_name = $_SESSION['name'];
   $query = "SELECT * FROM student WHERE id = ?";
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
                   FROM batch_students
                   WHERE student_id = ? AND batch_id = ?";
     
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
               header('Location: courses.php'); 
               exit;
         }
     
         $stmt->close();
     } else {
         header('Location: courses.php'); 
         exit;
     }
   }
   else{
      header('Location: login.php'); 
      exit;
   }

   $profile = $user_details['profile'];
}


elseif($_SESSION['role'] == "admin")
{
   $role = $_SESSION['role'];
   $user_id = $_SESSION['user_id'];
   $user_name = $_SESSION['name'];

   $query = "SELECT * FROM admin WHERE id = ?";
   $stmt = $conn->prepare($query);
   $stmt->bind_param('i', $user_id);
   $stmt->execute();
   $result = $stmt->get_result();

   if($result->num_rows > 0){
      $user_details = $result->fetch_assoc();
   }
   else{
      header('Location: login.php'); 
      exit;
   }

   $profile = $user_details['profile'];
}
elseif($_SESSION['role'] == "teacher")
{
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
                    $_SESSION['batch_id'] = $batch_id;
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
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>s</title>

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
      <a href="profile.php" class="btn">view profile</a>
   </div>

   <nav class="navbar">
      <a href="home.php"><i class="fas fa-home"></i><span>home</span></a>
      <a href="about.html"><i class="fas fa-question"></i><span>about</span></a>
      <a href="courses.php"><i class="fas fa-graduation-cap"></i><span>courses</span></a>
      <a href="teachers.php"><i class="fas fa-chalkboard-user"></i><span>teachers</span></a>
      <a href="contact.html"><i class="fas fa-headset"></i><span>contact us</span></a>
   </nav>

</div>

<section class="playlist-details">
   <h1 class="heading">Playlist Details</h1>
   <div class="row">
      <div class="column">
         <form action="" method="post" class="save-playlist">
            <button type="submit"><i class="far fa-bookmark"></i> <span>Save Playlist</span></button>
         </form>

         <div class="thumb">
            <img src="<?php echo htmlspecialchars($batch['thumbnail']); ?>" alt="">
            <span>Batch ID: <?php echo htmlspecialchars($batch['id']); ?></span>
         </div>
      </div>
      <div class="column">
         <div class="tutor">
            <img src="<?php echo htmlspecialchars($teacher['profile']); ?>" alt="">
            <div>
               <h3><?php echo htmlspecialchars($teacher['name']); ?></h3>
               <span><?php echo htmlspecialchars($batch['date_created']); ?></span>
            </div>
         </div>

         <div class="details">
            <h3><?php echo htmlspecialchars($batch['title']); ?></h3>
            <p><?php echo htmlspecialchars($batch['description']); ?></p>
            
               <?php
                  if($role == 'teacher')
                  {  
                     echo '<a href="addAssignment.php?batch_id=' . urlencode($batch['id']) . '" class="inline-btn">Add Assignment</a>';
                     echo '<a href="markAttendance.php?batch_id=' . urlencode($batch['id']) . '" class="inline-btn">Mark Attendance</a>   ';
                     echo '<a href="attendanceReport.php?batch_id=' . urlencode($batch['id']) . '" class="inline-btn">Attendance Report</a>';
                     echo '<a href="createLecture.php?batch_id=' . urlencode($batch['id']) . '" class="inline-btn">Start Lecture</a>';
                  }
               ?>      
         </div>
      </div>
   </div>
</section>

<section class="courses">

   <h1 class="heading">Assignments</h1>

   <div class="box-container">

      <?php
      $query = "SELECT a.assignment_name AS assignment_name, a.deadline, a.assignment_pdf, a.id
               FROM assignments a 
               WHERE a.batch_id = ?";
      $stmt = $conn->prepare($query);
      $stmt->bind_param("i", $batch_id);
      $stmt->execute();
      $result = $stmt->get_result();
      ?>

      <?php while ($assignment = $result->fetch_assoc()): ?>
         <div class="box">
            <div class="tutor">
               <div class="info">
                  <h3><?php echo htmlspecialchars($assignment['assignment_name']); ?></h3> 
                  <span>Due Date: <?php echo htmlspecialchars($assignment['deadline']); ?></span> 
               </div>
            </div>
            <div class="thumb">
               <img src="images/assignment.png" alt="">
            </div>
            <a href="uploads/assignments/<?php echo htmlspecialchars($assignment['assignment_pdf']); ?>" class="inline-btn">View Assignment</a> 

            <?php
            // Check if the user is a student
            if ($role == 'student') {
               // Check if the student has already submitted the assignment
               $submission_query = "SELECT pdf_path, remark, score, comment FROM assignment_submissions WHERE assignment_id = ? AND student_id = ?";
               $submission_stmt = $conn->prepare($submission_query);
               $submission_stmt->bind_param('ii', $assignment['id'], $user_id); // $user_id should be set when the user logs in
               $submission_stmt->execute();
               $submission_stmt->store_result();
            
               if ($submission_stmt->num_rows > 0) {
                  // Student has already submitted the assignment
                  $submission_stmt->bind_result($pdf_path, $remark, $score, $comment);
                  $submission_stmt->fetch();
            
                  // Display the "Assignment Submitted" button with the submitted file link
                  echo '<a href="' . htmlspecialchars($pdf_path) . '" class="inline-btn">Assignment Submitted </a>';
            
                  // If there's a remark from the teacher, display it below the button
                  if (!empty($remark)) {
                     echo '<br><br><div class="remark"><span><strong>Your Comment:</strong> ' . htmlspecialchars($comment) . '</span></div>';
                     echo '<br><div class="remark"><span><strong>Remark:</strong> ' . htmlspecialchars($remark) . '</span></div>';
                     echo '<br><div class="remark"><span><strong>Score:</strong> ' . htmlspecialchars($score) . '</span></div>';
                  } else {
                     echo '<br><br><div class="remark"><span><strong>Your Comment:</strong> ' . htmlspecialchars($comment) . '</span></div>';
                     echo '<br><div class="remark"><span><strong>Remark:</strong> No remarks yet.</span></div>';
                  }
               } else {
                  // Student hasn't submitted the assignment yet
                  echo '<a href="submitAssignment.php?assignment_id=' . urlencode($assignment['id']) . '" class="inline-btn">Submit Assignment</a>';
               }

               $submission_stmt->close();
            } else if ($role == 'teacher') {
               // For teachers, display a button to view the report
               echo '<a href="assignmentReport.php?assignment_id=' . urlencode($assignment['id']) . '" class="inline-btn">View Report</a>';
            }
            ?>
         </div>
      <?php endwhile; ?>
   </div>

   <?php
   $stmt->close();
   ?>
</section>




<section class="playlist-videos">

   <h1 class="heading">scheduled Lectures</h1>

   <div class="box-container">
      <?php

         $sql = "SELECT l.lecture_id, l.lecture_name, b.thumbnail, l.lecture_start_time
         FROM lectures l
         JOIN batches b ON l.batch_id = b.id
         WHERE l.batch_id = ?
         AND l.lecture_end_time > NOW()";

         $stmt = $conn->prepare($sql);
         $stmt->bind_param("i", $batch_id); // Assuming $batch_id is already set
         $stmt->execute();
         $result = $stmt->get_result();
         
         while ($row = $result->fetch_assoc()):
         ?>
               <form action="lectureMeet.php" method="POST">

                  <button type="submit" name="lecture_name" value="<?php echo htmlspecialchars($row['lecture_name']); ?>" class="box">
                     <i class="fas fa-play"></i>
                     <img src="<?php echo htmlspecialchars($row['thumbnail']); ?>" alt="Lecture Thumbnail">
                     <h3><?php echo htmlspecialchars($row['lecture_name']); ?> <br> <?php echo htmlspecialchars($row['lecture_start_time']); ?></h3>
                  </button>

                </form>
            <?php endwhile; ?>
      
            <?php
            $stmt->close();

         ?>

      <!-- <a class="box" href="watch-video.html">
         <i class="fas fa-play"></i>
         <img src="images/post-1-2.png" alt="">
         <h3>complete HTML tutorial (part 02)</h3>
      </a> -->

   </div>

</section>













<footer class="footer">

   &copy; copyright @ 2024 by <span>saad</span> | all rights reserved!

</footer>

<!-- custom js file link  -->
<script src="js/script.js"></script>

   
</body>
</html>