<?php
session_start();
include('db_connection.php'); // Make sure to include your database connection file

$errormessaage = " ";

if(isset($_POST['verify_otp'])){
    $entered_otp = $_POST['otp'];


    if($entered_otp == $_SESSION['otp']){

      if(isset($_FILES['profile']) && $_FILES['profile']['error'] == 0){
            $file_name = $_FILES['profile']['name'];
            $file_tmp = $_FILES['profile']['tmp_name'];
            $upload_dir = 'images/profile_photo/'; 


            $file_ext = pathinfo($file_name, PATHINFO_EXTENSION); 
            $unique_name = uniqid('profile_', true) . '.' . $file_ext;
            $file_path = $upload_dir . $unique_name;


            if(move_uploaded_file($file_tmp, $file_path)){

               $name = $_SESSION['name'];
                $email = $_SESSION['email'];
                $pass = $_SESSION['pass'];

                $adm_date = date('Y-m-d'); 


                $query = "INSERT INTO student (name, mailid, pass, profile, adm_date, status) 
                          VALUES ('$name', '$email', '$pass', '$file_path', '$adm_date', 'inactive')";

                if(mysqli_query($conn, $query)){
                    echo "Registration successful!";

                    session_unset();
                    session_destroy();
                    header('Location: login.php');
                    exit;
                } else {
                    $errormessaage = "Error Occured Try Again";
                }
            } else {
                $errormessaage = "Failed to upload profile photo.";
            }
        } else {
            $errormessaage = "No profile photo uploaded.";
        }
    } else {
        $errormessaage = "Invalid OTP.";
    }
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

   <form action="verify_otp.php" method="post" enctype="multipart/form-data">

      <h3>Enter OTP</h3>
      <p>OTP <span>*</span></p>
      <input type="text" name="otp" placeholder="Enter the OTP" required maxlength="6" class="box">
      <p>Upload your profile photo <span>*</span></p>
      <input type="file" name="profile" accept="image/*" required class="box">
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