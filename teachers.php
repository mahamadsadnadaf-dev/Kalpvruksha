<?php
session_start(); 
include('db_connection.php'); 

if(!isset($_SESSION['user_id']) || !isset($_SESSION['name']) || !isset($_SESSION['role'])){

   $role = 'visitor';
}
elseif($_SESSION['role'] == "student")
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
   <title>teachers</title>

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

      <?php

         if($role != 'visitor') {
            echo "<div class='profile'>
                  <img src='" . htmlspecialchars($profile) . "' class='image' alt=''>
                  <h3 class='name'>" . htmlspecialchars($user_name) . "</h3>
                  <p class='role'>" . htmlspecialchars($role) . "</p>
                  <a href='profile.php' class='btn'>view profile</a>
                  <div class='flex-btn'>
                        <a href='logout.php' class='option-btn'>Log Out</a>
                  </div>
                  </div>";
         }

         ?>

   </section>

</header>   

<div class="side-bar">

   <div id="close-btn">
      <i class="fas fa-times"></i>
   </div>

   <div class="profile">

   <?php
   if($role != 'visitor') {
       echo "<img src='$profile' class='image' alt=''>
             <h3 class='name'>$user_name</h3>
             <p class='role'>$role</p>
                <a href='profile.php' class='btn'>view profile</a>";
   } else {
       echo "<img src='images/kplogo.png' class='image' alt=''>
             <h3 class='name'>Kalpavruksha</h3>
             <p class='role'>Inspiring Success</p>
             <a href='home.php' class='btn'>Home</a>";
   }
   ?>
   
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

   <h1 class="heading">expert teachers</h1>

   <form action="" method="post" class="search-tutor">
      <input type="text" name="search_box" placeholder="search tutors..." required maxlength="100">
      <button type="submit" class="fas fa-search" name="search_tutor"></button>
   </form>

   <div class="box-container">

      <?php
         if($role == 'visitor')
         {
            echo "<div class='box offer'>
                  <h3>Are you a Teacher?</h3>
                  <p>Start teaching and spark the future.</p>
                  <a href='teacherlogin.php' class='inline-btn'>Log In</a>
                  </div>";
         }
         elseif($role == 'admin')
         {
            echo "<div class='box offer'>
                  <h3>Add a new teacher</h3>
                  <p>Continue to add a new tutor account.</p>
                  <a href='addteacher.php' class='inline-btn'>Start Now</a>
                  </div>";
         }

         // Get teacher details along with batch and lecture counts
         $sql = "
         SELECT 
            t.id,
            t.name,
            t.mail,
            t.profile,
            COUNT(DISTINCT b.id) AS total_batches,
            COUNT(DISTINCT l.lecture_id) AS total_lectures
         FROM teacher t
         LEFT JOIN batches b ON t.id = b.teacher_id
         LEFT JOIN lectures l ON b.id = l.batch_id
         GROUP BY t.id
         ORDER BY t.name;
      ";

         $result = $conn->query($sql);

         if ($result->num_rows > 0) {
         while ($row = $result->fetch_assoc()) {
            $name = $row['name'];
            $profile = $row['profile'];
            $batches = $row['total_batches'];
            $lectures = $row['total_lectures'];
            echo "
            <div class='box'>
               <div class='tutor'>
                     <img src='$profile' alt='Profile Picture'>
                     <div>
                        <h3>$name</h3>
                        <span>Teacher</span>
                     </div>
               </div>
               <p>Total Batches: <span>$batches</span></p>
               <p>Total Lectures: <span>$lectures</span></p>
            </div>";
         }
         } else {
         echo "No teacher found.";
         }
      ?>

      <!-- <div class="box">
         <div class="tutor">
            <img src="images/pic-2.jpg" alt="">
            <div>
               <h3>john deo</h3>
               <span>developer</span>
            </div>
         </div>
         <p>total Batches : <span>4</span></p>
         <p>total Lectures : <span>18</span></p>
      </div> -->

   </div>

</section>














<footer class="footer">

   &copy; copyright @ 2024 by <span>saad</span> | all rights reserved!

</footer>

<!-- custom js file link  -->
<script src="js/script.js"></script>

   
</body>
</html>