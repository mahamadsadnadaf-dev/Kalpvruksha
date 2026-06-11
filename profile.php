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
   <title>profile</title>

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

<section class="user-profile">

   <h1 class="heading">your profile</h1>

   <div class="info">

      <div class="user">
         <img src="<?php echo $profile ?>" alt="">
         <h3> <?php echo $user_name ?></h3></h3>
         <p><?php echo $role; ?></p>
      </div>
   
      <div class="box-container">
   
      <?php 
      if ($role == "student")
      {
         $user_id = $_SESSION['user_id'] ?? null;

         $enrolled_batches = $submissions = 0;
         if ($user_id) {
            $stmt = $conn->prepare("
               SELECT 
                     (SELECT COUNT(*) FROM batch_students WHERE student_id = ?) AS enrolled_batches,
                     (SELECT COUNT(*) FROM assignment_submissions WHERE student_id = ?) AS submissions
            ");
            $stmt->bind_param("ii", $user_id, $user_id);
            $stmt->execute();
            $stmt->bind_result($enrolled_batches, $submissions);
            $stmt->fetch();
            $stmt->close();
         }?>

<div class="box">
            <div class="flex">
               <i class="fa-solid fa-chalkboard"></i>
               <div>
                     <span><?= $enrolled_batches; ?></span>
                     <p>Enrolled Batches</p>
               </div>
            </div>
         </div>

         <div class="box">
            <div class="flex">
            <i class="fa-solid fa-list-check"></i>
               <div>
                     <span><?= $submissions; ?></span>
                     <p>Submissions</p>
               </div>
            </div>
         </div>
      <?php 
      }
      else if($role == "teacher")
      {
         $user_id = $_SESSION['user_id'] ?? null;

         $enrolled_batches = $submissions = 0;
         if ($user_id) {
            $stmt = $conn->prepare("
               SELECT 
               (SELECT COUNT(*) FROM batches WHERE teacher_id = ?) AS enrolled_batches,
               (SELECT COUNT(*) 
               FROM lectures l
               JOIN batches b ON l.batch_id = b.id
               WHERE b.teacher_id = ?) AS total_lectures
            ");

            $stmt->bind_param("ii", $user_id, $user_id);
            $stmt->execute();
            $stmt->bind_result($enrolled_batches, $submissions);
            $stmt->fetch();
            $stmt->close();
         }
         ?>
         
         <div class="box">
            <div class="flex">
               <i class="fa-solid fa-chalkboard"></i>
               <div>
                     <span><?= $enrolled_batches; ?></span>
                     <p>Enrolled Batches</p>
               </div>
            </div>
         </div>

         <div class="box">
            <div class="flex">
            <i class="fa-solid fa-list-check"></i>
               <div>
                     <span><?= $submissions; ?></span>
                     <p>Lectures Held</p>
               </div>
            </div>
         </div>
         <?php
      }
         ?>
   
      </div>
   </div>

</section>














<footer class="footer">

   &copy; copyright @ 2024 by <span>saad</span> | all rights reserved!

</footer>

<!-- custom js file link  -->
<script src="js/script.js"></script>

   
</body>
</html>