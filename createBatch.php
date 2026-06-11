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

if (isset($_POST['submit'])) {
    $title = $_POST['title'];
    $description = $_POST['description'];
    $status = $_POST['status'];
    $teacher_id = $_POST['teacher_id'];

    if (isset($_FILES['thumbnail']) && $_FILES['thumbnail']['error'] == 0) {
        $file_name = $_FILES['thumbnail']['name'];
        $file_tmp = $_FILES['thumbnail']['tmp_name'];
        $upload_dir = 'images/batch_thumbnails/'; 

        $file_ext = pathinfo($file_name, PATHINFO_EXTENSION);
        $unique_name = uniqid('batch_', true) . '.' . $file_ext;
        $file_path = $upload_dir . $unique_name;

        if (move_uploaded_file($file_tmp, $file_path)) {

            $query = "INSERT INTO batches (title, description, thumbnail, teacher_id, status, date_created) 
                      VALUES (?, ?, ?, ?, ?, NOW())";
            $stmt = $conn->prepare($query);
            $stmt->bind_param("sssis", $title, $description, $file_path, $teacher_id, $status);

            if ($stmt->execute()) {
                $error_message = "Batch created successfully!";
            } else {
                $error_message = "Error: " . $stmt->error;
            }
        } else {
            $error_message = "Failed to upload thumbnail.";
        }
    } else {
        $error_message = "No thumbnail uploaded.";
    }
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Create Batch</title>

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

<section class="form-container">

    <form action="" method="post" enctype="multipart/form-data">
            <h3>Create Batch</h3>
            <p>Batch Title <span>*</span></p>
            <input type="text" name="title" placeholder="Enter batch title" required maxlength="50" class="box">
            <p>Batch Description <span>*</span></p>
            <input type="text" name="description" placeholder="Enter batch description" required maxlength="255" class="box">
            <p>Upload Thumbnail <span>*</span></p>
            <input type="file" name="thumbnail" accept="image/*" required class="box">
            <p>Account Status <span>*</span></p>
            <input type="text" name="status" placeholder="Enter account status" required maxlength="50" class="box">
            <p>Select Teacher <span>*</span></p>
            <select name="teacher_id" required class="box">
                <?php

                $teacher_query = "SELECT id, name FROM teacher WHERE status = 'active'";
                $teacher_result = $conn->query($teacher_query);
                while($teacher_row = $teacher_result->fetch_assoc()) {
                    echo "<option value='{$teacher_row['id']}'>{$teacher_row['name']}</option>";
                }
                ?>
            </select>
            <input type="submit" value="Create Batch" name="submit" class="btn">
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