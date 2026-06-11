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

if(isset($_GET['batch_id'])) {

    $batch_id = $_GET['batch_id'];
    
} else {
    header('Location: editBatch.php'); 
      exit;
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Edit Batch</title>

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


</section>

<section class="about">

    <?php

        $query = "SELECT s.id, s.name, s.score 
                FROM student s
                JOIN batch_students bs ON s.id = bs.student_id
                WHERE bs.batch_id = ?";
        $stmt = $conn->prepare($query);
        $stmt->bind_param("i", $batch_id);
        $stmt->execute();
        $students_in_batch = $stmt->get_result();

        $query = "SELECT s.id, s.name, s.score 
                FROM student s
                LEFT JOIN batch_students bs ON s.id = bs.student_id AND bs.batch_id = ?
                WHERE bs.student_id IS NULL";
        $stmt = $conn->prepare($query);
        $stmt->bind_param("i", $batch_id);
        $stmt->execute();
        $students_not_in_batch = $stmt->get_result();
    ?>
    
    <h1 class="heading">Students In Batch</h1>
    
        <?php while ($student = $students_in_batch->fetch_assoc()): ?>
            <div class="box-container">
                <div class="box">
                    <i class="fas fa-user-graduate"></i>
                    <div>
                        <h3><?php echo htmlspecialchars($student['name']); ?></h3>
                        <p>Score: <?php echo htmlspecialchars($student['score']); ?></p>
                    </div>
                    <form action="manage_students.php" method="post" style="display: inline;">
                        <input type="hidden" name="batch_id" value="<?php echo htmlspecialchars($batch_id); ?>">
                        <input type="hidden" name="student_id" value="<?php echo htmlspecialchars($student['id']); ?>">
                        <input type="submit" name="remove_student" value="Remove" class="btn">
                    </form>
                </div>
            </div>
        <?php endwhile; ?>
    

<!-- 
    <div class="box-container">

        <div class="box">
            <i class="fas fa-user-graduate"></i>
            <div>
                <h3>Student Name</h3>
                <p>Score</p>
            </div>
            <input type="checkbox" name="" id="" class="check">
        </div>

    </div> -->

    <br><br><br><br>

    <h1 class="heading">Students Not In Batch</h1>

    <?php while ($student = $students_not_in_batch->fetch_assoc()): ?>
        <div class="box-container">
            <div class="box">
                <i class="fas fa-user-graduate"></i>
                <div>
                    <h3><?php echo htmlspecialchars($student['name']); ?></h3>
                    <p>Score: <?php echo htmlspecialchars($student['score']); ?></p>
                </div>
                <form action="manage_students.php" method="post" style="display: inline;">
                    <input type="hidden" name="batch_id" value="<?php echo htmlspecialchars($batch_id); ?>">
                    <input type="hidden" name="student_id" value="<?php echo htmlspecialchars($student['id']); ?>">
                    <input type="submit" name="add_student" value="Add" class="btn">
                </form>
            </div>
        </div>
        <?php endwhile; ?>

        <br><br><br><br>

    <h1 class="heading">Allocate New Teacher</h1>

    <form action="updateTeacher.php" method="post">
        <div class="box-container">
            <div class="box">
                <i class="fas fa-user-graduate"></i>
                <div>
                    <div class="select-container btn">
                        <select name="teacher_id" id="teacher" required>
                            <option value="" disabled selected>Select a teacher</option>
                            <?php
                                $query = "SELECT id, name FROM teacher";
                                $result = $conn->query($query);

                                if ($result->num_rows > 0) {
                                    while ($teacher = $result->fetch_assoc()) {
                                        echo '<option value="' . htmlspecialchars($teacher['id']) . '">' . htmlspecialchars($teacher['name']) . '</option>';
                                    }
                                } else {
                                    echo '<option value="" disabled>No teachers available</option>';
                                }
                            ?>
                        </select>
                    </div>
                </div>
                <br>
            </div>
            <input type="hidden" name="batch_id" value="<?php echo htmlspecialchars($batch_id); ?>">
            <input type="submit" value="Allocate Teacher" class="btn">
        </div>
    </form>


</section> 














<footer class="footer">

   &copy; copyright @ 2024 by <span>saad</span> | all rights reserved!

</footer>

<!-- custom js file link  -->
<script src="js/script.js"></script>

</body>
</html>