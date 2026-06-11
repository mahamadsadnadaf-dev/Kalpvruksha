<?php
session_start();
include('db_connection.php'); 

$errormessaage = " ";

if(isset($_SESSION['otp']))
{
   if(isset($_POST['verify_otp']))
   {
      $entered_otp = $_POST['otp'];

      if($entered_otp == $_SESSION['otp']){     
        
        $mail = $_SESSION['mail'];
        $role = $_SESSION['role'];
        $user_id = null;
    
        if($role === 'admin') {
  
           $query = "SELECT id FROM admin WHERE mailid = ?";
            $stmt = $conn->prepare($query);
            $stmt->bind_param("s", $mail);
            $stmt->execute();
            $result = $stmt->get_result();
    
            if($result->num_rows > 0) {
  
                $row = $result->fetch_assoc();
                $user_id = $row['id'];

            } else {
  
                 $errormessaage = "No admin account found for this email.";
            }
        } elseif($role === 'teacher') {
  
            $query = "SELECT id FROM teacher WHERE mail = ?";
            $stmt = $conn->prepare($query);
            $stmt->bind_param("s", $mail);
            $stmt->execute();
            $result = $stmt->get_result();
    
            if($result->num_rows > 0) {
  
                $row = $result->fetch_assoc();
                $user_id = $row['id'];
            } else {
  
              $errormessaage = "No teacher account found for this email.";
            }
        } else {
  
           $errormessaage = "Invalid role specified.";
        }
    
        if($user_id) {
            $_SESSION['user_id'] = $user_id;
        }
        
        header('Location: home.php');
      }
    
   }     
} 
else{

   header('Location: login.php');
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>login</title>

   <!-- font awesome cdn link  -->
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.2/css/all.min.css">

   <!-- custom css file link  -->
   <link rel="stylesheet" href="css/style.css">

</head>
<body>

<header class="header">
   
   <section class="flex">

      <a href="home.php" class="logo">Kalpa&#127795;</a>

      <div class="icons">
         <div id="menu-btn" class="fas fa-bars"></div>
         <div id="search-btn" class="fas fa-search"></div>
         <div id="toggle-btn" class="fas fa-sun"></div>
      </div>

   </section>

</header>   

<div class="side-bar">

   <div id="close-btn">
      <i class="fas fa-times"></i>
   </div>

   <div class="profile">
      <img src="images/kplogo.png" class="image" alt="">
      <h3 class="name">Kalpavruksha</h3>
      <p class="role">Inspiring Success</p>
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

   <form action="teacherOTP.php" method="post" enctype="multipart/form-data">

      <h3>Enter OTP</h3>
      <p>OTP <span>*</span></p>
      <input type="text" name="otp" placeholder="Enter the OTP" required maxlength="6" class="box">
      <input type="submit" value="Verify OTP and Register" name="verify_otp" class="btn">
        <br>
      <h3 id="error-message"><?php echo $errormessaage ?></h3>

   </form>

</section>
















<footer class="footer">

   &copy; copyright @ 2024 by <span>saad</span> | all rights reserved!

</footer>

<!-- custom js file link  -->
<script src="js/script.js"></script>

   
</body>
</html>