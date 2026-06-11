<?php
// Database connection

session_start(); 

include('db_connection.php'); 

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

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
        //   echo "<p>Invalid batch ID.</p>";
      }
 
    }
    else{
       header('Location: login.php'); 
       exit;
    }
 
    $profile = $user_details['profile'];
 }

// Initialize variables
$batch_id = isset($_GET['batch_id']) ? htmlspecialchars($_GET['batch_id']) : null;
$message = "";

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $batch_id = htmlspecialchars($_POST['batch_id']);
    $lecture_name = htmlspecialchars($_POST['lecture_name']);
    $lecture_start_time = htmlspecialchars($_POST['lecture_start_time']);
    $lecture_end_time = htmlspecialchars($_POST['lecture_end_time']);

    if (!empty($batch_id) && !empty($lecture_name) && !empty($lecture_start_time) && !empty($lecture_end_time)) {
        $sql = "INSERT INTO lectures (batch_id, lecture_name, lecture_start_time, lecture_end_time) VALUES (?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssss", $batch_id, $lecture_name, $lecture_start_time, $lecture_end_time);

        if ($stmt->execute()) {
            $message = "Lecture scheduled successfully!";
        } else {
            $message = "Error scheduling lecture: " . $stmt->error;
        }
        $stmt->close();
    } else {
        $message = "Please fill in all fields.";
    }
}


$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Schedule Lecture</title>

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

<section class="form-container">


    <form action="createLecture.php" method="POST">

        <h3>Schedule a Lecture</h3>

        <input type="hidden" name="batch_id" value="<?php echo $batch_id; ?>">

        <p>Lecture Title <span>*</span></p>        
        <input type="text" id="lecture_name" name="lecture_name" required placeholder="Title" class="box">

        <p>Start Time <span>*</span></p>
        <input type="datetime-local" id="lecture_start_time" name="lecture_start_time" required placeholder="Start Time" class="box">

        <p>End Time <span>*</span></p>
        <input type="datetime-local" id="lecture_end_time" name="lecture_end_time" required placeholder="End Time" class="box">

        <button type="submit" class="btn">Schedule Lecture</button>

        <br>
        <?php if (!empty($message)): ?>
            <h3 id="error-message"><?php echo $message; ?></h3>
        <?php endif; ?>
        <br>

    </form>

</section>


<footer class="footer">

&copy; copyright @ 2024 by <span>saad</span> | all rights reserved!

</footer>

<!-- custom js file link  -->
<script src="js/script.js"></script>

</body>
</html>
