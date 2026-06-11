<?php
session_start();
include('db_connection.php'); 
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
require './PHPMailer/src/Exception.php';
require './PHPMailer/src/PHPMailer.php';
require './PHPMailer/src/SMTP.php';

$error_message = '';

if(isset($_POST['submit'])) {
   $email = $_POST['email'];
   $error_message = '';

   $admin_query = "SELECT * FROM admin WHERE mailid = ?";
   $stmt = $conn->prepare($admin_query);
   $stmt->bind_param("s", $email);
   $stmt->execute();
   $admin_result = $stmt->get_result();

   if($admin_result->num_rows > 0) {
       $admin_details = $admin_result->fetch_assoc();

       if ($admin_details['status'] === 'active') {

           $otp = rand(100000, 999999);
           $_SESSION['otp'] = $otp;

           $_SESSION['role'] = "admin";
           $_SESSION['mail'] = $admin_details['mailid'];
           $_SESSION['name'] = $admin_details['name'];

           $mail = new PHPMailer(true);

            try {
               $mail->isSMTP();                                            // Send using SMTP
               $mail->Host       = 'smtp.gmail.com';                    // Set the SMTP server to send through
               $mail->SMTPAuth   = true;                                   // Enable SMTP authentication
               $mail->Username   = '';                     // SMTP username
               $mail->Password   = '';                               // SMTP password
               $mail->SMTPSecure = 'tls';         // Enable TLS encryption; PHPMailer::ENCRYPTION_SMTPS encouraged
               $mail->Port       = 587;                                    // TCP port to connect to, use 465 for PHPMailer::ENCRYPTION_SMTPS above
               $mail->setFrom('', 'Atharva');
               $mail->addAddress($_SESSION['mail'], $_SESSION['name']);     // Add a recipient
               $mail->Subject = 'Kalpavruksha OTP Verification';
               $mail->Body    = 'Your OTP for Kalpa&#127795; account login is <b>'.$otp.'</b>';
               $mail->AltBody = 'Your OTP for account login is '.$otp;
               $mail->send();
               header('Location: teacherOTP.php'); 
               exit;
            } catch (Exception $e) {
               echo 'Error: ';
            }

       } else {
           $error_message = "Your admin account is inactive.";
       }
   } else {

      $teacher_query = "SELECT * FROM teacher WHERE mail = ?";
       $stmt = $conn->prepare($teacher_query);
       $stmt->bind_param("s", $email);
       $stmt->execute();
       $teacher_result = $stmt->get_result();

       if($teacher_result->num_rows > 0) {
           $teacher_details = $teacher_result->fetch_assoc();

           if ($teacher_details['status'] === 'active') {

            $otp = rand(100000, 999999);
            $_SESSION['otp'] = $otp;
            $_SESSION['role'] = 'teacher';
            $_SESSION['mail'] = $teacher_details['mail'];
            $_SESSION['name'] = $teacher_details['name'];
 
            $mail = new PHPMailer(true);
 
             try {
                $mail->isSMTP();                                            // Send using SMTP
                $mail->Host       = 'smtp.gmail.com';                    // Set the SMTP server to send through
                $mail->SMTPAuth   = true;                                   // Enable SMTP authentication
                $mail->Username   = 'atharvamane44@gmail.com';                     // SMTP username
                $mail->Password   = 'ommyuvbgsbcjejkb';                               // SMTP password
                $mail->SMTPSecure = 'tls';         // Enable TLS encryption; PHPMailer::ENCRYPTION_SMTPS encouraged
                $mail->Port       = 587;                                    // TCP port to connect to, use 465 for PHPMailer::ENCRYPTION_SMTPS above
                $mail->setFrom('atharvamane44@gmail.com', 'Atharva');
                $mail->addAddress($_SESSION['mail'],$_SESSION['name']);     // Add a recipient
                $mail->Subject = 'Kalpavruksha OTP Verification';
                $mail->Body    = 'Your OTP for Kalpa&#127795; Account Login is <b>'.$otp.'</b>';
                $mail->AltBody = 'Your OTP for account login is '.$otp;
                $mail->send();
                header('Location: teacherOTP.php'); 
                exit;
             } catch (Exception $e) {
                echo 'Error: ';
             }
 
           } else {
               $error_message = "Your teacher account is inactive.";
           }
       } else {
           $error_message = "No account found with this email.";
       }
   }

   $stmt->close();
   $conn->close();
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

   <form action="" method="post" enctype="multipart/form-data">
      <h3>Login now</h3>
      <p>Your Email <span>*</span></p>
      <input type="email" name="email" placeholder="enter your email" required maxlength="50" class="box">
      <input type="submit" value="login new" name="submit" class="btn">
      <br>
      <h3 id="error-message"><?php echo $error_message  ?></h3>

    </form>

</section>















<footer class="footer">

   &copy; copyright @ 2024 by <span>saad</span> | all rights reserved!

</footer>

<!-- custom js file link  -->
<script src="js/script.js"></script>

   
</body>
</html>