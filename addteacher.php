<?php
session_start(); 
include('db_connection.php'); 

$error_message = "";

if(!isset($_SESSION['user_id']) || !isset($_SESSION['name']) || !isset($_SESSION['role'])  ){

   header('Location: login.php'); 
    exit;
}
if($_SESSION['role']!= "admin")
{
    header('Location: login.php'); 
    exit;
}
else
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
   if(isset($_POST['submit'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $status = $_POST['status'];

    if(isset($_FILES['profile']) && $_FILES['profile']['error'] == 0){
        $file_name = $_FILES['profile']['name'];
        $file_tmp = $_FILES['profile']['tmp_name'];
        $upload_dir = 'images/profile_photo/'; 

        $file_ext = pathinfo($file_name, PATHINFO_EXTENSION);
        $unique_name = uniqid('teacher_', true) . '.' . $file_ext;
        $file_path = $upload_dir . $unique_name;

        if(move_uploaded_file($file_tmp, $file_path)){

            $query = "INSERT INTO teacher (name, mail, profile, status) VALUES (?, ?, ?, ?)";
            $stmt = $conn->prepare($query);
            $stmt->bind_param("ssss", $name, $email, $file_path, $status);

            if($stmt->execute()){
                $error_message = "Teacher registered successfully!";
            } else {
                $error_message = "Error: " . $stmt->error;
            }
        } else {
            $error_message = "Failed to upload profile photo.";
        }
    } else {
        $error_message = "No profile photo uploaded.";
    }
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Add Teacher</title>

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
      <a href="profile.html" class="btn">Aim</a>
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

   <form action="" method="post" enctype="multipart/form-data">
      <h3>Create Teacher</h3>
      <p>Teacher name <span>*</span></p>
      <input type="text" name="name" placeholder="enter your name" required maxlength="50" class="box">
      <p>Teacher email <span>*</span></p>
      <input type="email" name="email" placeholder="enter your email" required maxlength="50" class="box">
      <p>Upload Teacher photo<span>*</span></p>
      <input type="file" name="profile" accept="image/*" required class="box">
      <p>Account Status <span>*</span></p>
      <input type="text" name="status" placeholder="enter account status" required maxlength="50" class="box">
      <input type="submit" value="Register New Teacher" name="submit" class="btn">
      <br>
      <h3 id="error-message"><?php echo $error_message ?></h3>
   </form>

</section>















<footer class="footer">

   &copy; copyright @ 2024 by <span>saad</span> | all rights reserved!

</footer>

<!-- custom js file link  -->
<script src="js/script.js"></script>

   
</body>
</html>