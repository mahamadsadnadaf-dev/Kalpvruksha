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
   <title>courses</title>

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
                  <p class='role'>$role</p>";
         } else {
            echo "<img src='images/kplogo.png' class='image' alt=''>
                  <h3 class='name'>Kalpavruksha</h3>
                  <p class='role'>Inspiring Success</p>";
         }
      ?>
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

<section class="courses">

   <h1 class="heading">our courses</h1>

   <div class="box-container">

   <?php

      if($role == 'admin')
      {
         echo "<div class='box offer'>
                  <h3>Create or Edit Batch</h3>
                  <p>Create a new batch, allocate teacher, add students and edit batches</p>
                  <a href='createBatch.php' class='inline-btn'>Create Batch</a>
                  <br>
                  <a href='editBatch.php' class='inline-btn'>Edit Batch</a>
               </div>";

      $query = "SELECT b.id, b.title, b.description, b.thumbnail AS batch_thumbnail, b.date_created, 
                 t.name AS teacher_name, t.profile AS teacher_profile 
               FROM batches b 
               JOIN teacher t ON b.teacher_id = t.id 
               ORDER BY b.date_created DESC";

      $result = $conn->query($query);

      if ($result->num_rows > 0) {
         while ($batch = $result->fetch_assoc()) {

            echo '<div class="box">
                     <div class="tutor">
                        <img src="' . htmlspecialchars($batch['teacher_profile']) . '" alt="Teacher Profile Picture">
                        <div class="info">
                           <h3>' . htmlspecialchars($batch['teacher_name']) . '</h3>
                           <span>' . htmlspecialchars($batch['date_created']) . '</span>
                        </div>
                     </div>
                     <div class="thumb">
                        <img src="' . htmlspecialchars($batch['batch_thumbnail']) . '" alt="Batch Thumbnail">
                        <span>Batch ID : '. htmlspecialchars($batch['id']) . '</span> <!-- You can adjust this dynamically if you have video counts -->
                     </div>
                     <h3 class="title">' . htmlspecialchars($batch['title']) . '</h3>
                     <a href="playlist.php?batch_id=' . urlencode($batch['id']) . '" class="inline-btn">view playlist</a>
                  </div>';
         }
      } else {
         echo '<p>No batches found.</p>';
      }
   }
   elseif($role == 'student')
   {
      $query = "SELECT b.id, b.title, b.description, b.thumbnail AS batch_thumbnail, b.date_created, 
         t.name AS teacher_name, t.profile AS teacher_profile 
         FROM batches b 
         JOIN batch_students bs ON b.id = bs.batch_id
         JOIN teacher t ON b.teacher_id = t.id
         WHERE bs.student_id = ?
         ORDER BY b.date_created DESC";

      $stmt = $conn->prepare($query);
      $stmt->bind_param("i", $user_id);
      $stmt->execute();
      $result = $stmt->get_result();

      if ($result->num_rows > 0) {
      while ($batch = $result->fetch_assoc()) {
      echo '<div class="box">
               <div class="tutor">
                  <img src="' . htmlspecialchars($batch['teacher_profile']) . '" alt="Teacher Profile Picture">
                  <div class="info">
                     <h3>' . htmlspecialchars($batch['teacher_name']) . '</h3>
                     <span>' . htmlspecialchars($batch['date_created']) . '</span>
                  </div>
               </div>
               <div class="thumb">
                  <img src="' . htmlspecialchars($batch['batch_thumbnail']) . '" alt="Batch Thumbnail">
                  <span>Batch ID : ' . htmlspecialchars($batch['id']) . '</span>
               </div>
               <h3 class="title">' . htmlspecialchars($batch['title']) . '</h3>
               <a href="playlist.php?batch_id=' . urlencode($batch['id']) . '" class="inline-btn">view playlist</a>
            </div>';
      }
      } else {
      echo '<p class="heading">You are not enrolled in any batches.</p>';
      }
   }

   elseif($role == 'teacher')
   {
      $query = "SELECT b.id, b.title, b.description, b.thumbnail AS batch_thumbnail, b.date_created, 
                     t.name AS teacher_name, t.profile AS teacher_profile
               FROM batches b
               JOIN teacher t ON b.teacher_id = t.id
               WHERE b.teacher_id = ?
               ORDER BY b.date_created DESC
               ";

      $stmt = $conn->prepare($query);
      $stmt->bind_param("i", $user_id);
      $stmt->execute();
      $result = $stmt->get_result();

      if ($result->num_rows > 0) {
      while ($batch = $result->fetch_assoc()) {
      echo '<div class="box">
               <div class="tutor">
                  <img src="' . htmlspecialchars($batch['teacher_profile']) . '" alt="Teacher Profile Picture">
                  <div class="info">
                     <h3>' . htmlspecialchars($batch['teacher_name']) . '</h3>
                     <span>' . htmlspecialchars($batch['date_created']) . '</span>
                  </div>
               </div>
               <div class="thumb">
                  <img src="' . htmlspecialchars($batch['batch_thumbnail']) . '" alt="Batch Thumbnail">
                  <span>Batch ID : ' . htmlspecialchars($batch['id']) . '</span>
               </div>
               <h3 class="title">' . htmlspecialchars($batch['title']) . '</h3>
               <a href="playlist.php?batch_id=' . urlencode($batch['id']) . '" class="inline-btn">view playlist</a>
            </div>';
      }
      } else {
      echo '<p class="heading">You are not enrolled in any batches.</p>';
      }
   }
   elseif($role == 'visitor')
   {
      $query = "SELECT DISTINCT b.id, b.title, b.description, b.thumbnail AS batch_thumbnail, b.date_created, 
         t.name AS teacher_name, t.profile AS teacher_profile 
         FROM batches b 
         JOIN batch_students bs ON b.id = bs.batch_id
         JOIN teacher t ON b.teacher_id = t.id
         ORDER BY b.date_created DESC";

      $stmt = $conn->prepare($query);
      $stmt->execute();
      $result = $stmt->get_result();

      if ($result->num_rows > 0) {
      while ($batch = $result->fetch_assoc()) {
      echo '<div class="box">
               <div class="tutor">
                  <img src="' . htmlspecialchars($batch['teacher_profile']) . '" alt="Teacher Profile Picture">
                  <div class="info">
                     <h3>' . htmlspecialchars($batch['teacher_name']) . '</h3>
                     <span>' . htmlspecialchars($batch['date_created']) . '</span>
                  </div>
               </div>
               <div class="thumb">
                  <img src="' . htmlspecialchars($batch['batch_thumbnail']) . '" alt="Batch Thumbnail">
                  <span>Batch ID : ' . htmlspecialchars($batch['id']) . '</span>
               </div>
               <h3 class="title">' . htmlspecialchars($batch['title']) . '</h3>
            </div>';
      }
      } else {
      echo '<p class="heading">You are not enrolled in any batches.</p>';
      }
   }

   ?>
      
   </div>

</section>














<footer class="footer">

   &copy; copyright @ 2024 by <span>saad</span> | all rights reserved!

</footer>

<!-- custom js file link  -->
<script src="js/script.js"></script>

   
</body>
</html>