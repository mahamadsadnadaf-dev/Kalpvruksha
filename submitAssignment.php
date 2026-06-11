<?php
session_start();
include 'db_connection.php';

if (!isset($_SESSION['user_id'])) {
    // Redirect if the user is not logged in
    header('Location: login.php');
    exit;
}

$user_id = $_SESSION['user_id'];
$assignment_id = isset($_GET['assignment_id']) ? intval($_GET['assignment_id']) : 0;

// Check if assignment and batch exist
$query = "SELECT a.batch_id FROM assignments a WHERE a.id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param('i', $assignment_id);
$stmt->execute();
$stmt->store_result();

if ($stmt->num_rows === 0) {
    // If the assignment doesn't exist, redirect to playlist page
    header('Location: playlist.php');
    exit;
}

$stmt->bind_result($batch_id);
$stmt->fetch();
$stmt->close();



// Check if the student is enrolled in the batch
$query = "SELECT 1 FROM batch_students WHERE student_id = ? AND batch_id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param('ii', $user_id, $batch_id);
$stmt->execute();
$stmt->store_result();

if ($stmt->num_rows === 0) {
    // If the student is not in the batch, redirect to the playlist page
    header('Location: courses.php');
    exit;
}

$stmt->close();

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

// Check if the form is submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $comment = isset($_POST['comment']) ? $_POST['comment'] : '';
    
    // Check if the PDF file is uploaded
    if (isset($_FILES['assignment_pdf']) && $_FILES['assignment_pdf']['error'] === UPLOAD_ERR_OK) {
        $file_tmp = $_FILES['assignment_pdf']['tmp_name'];
        $file_name = uniqid() . '_' . basename($_FILES['assignment_pdf']['name']);
        $upload_dir = 'uploads/submission/';
        
        // Create directory if it doesn't exist
        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0777, true);
        }

        $upload_path = $upload_dir . $file_name;

        // Move the uploaded file to the designated directory
        if (move_uploaded_file($file_tmp, $upload_path)) {
            // Insert assignment submission into the database
            $query = "INSERT INTO assignment_submissions (assignment_id, student_id, pdf_path, comment) VALUES (?, ?, ?, ?)";
            $stmt = $conn->prepare($query);
            $stmt->bind_param('iiss', $assignment_id, $user_id, $upload_path, $comment);
            $stmt->execute();
            
            // Redirect with a success message
            header('Location: playlist.php?batch_id=' . urlencode($batch_id));
            exit;
        } else {
            $error = 'Failed to upload the file.';
        }
    } else {
        $error = 'Please upload a valid PDF file.';
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Submit Assignment</title>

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

<?php if (isset($error)): ?>
    <p><?php echo $error; ?></p>
<?php endif; ?>

<section class="form-container">

        <form action="submitAssignment.php?assignment_id=<?php echo $assignment_id; ?>" method="POST" enctype="multipart/form-data">

        <h3>Assignment Submission</h3>

            <p for="assignment_pdf">Upload Assignment (PDF only):</p>
            <input type="file" name="assignment_pdf" id="assignment_pdf" accept="application/pdf" required class="box">
            <br>
            <p for="comment">Optional Comment:</p>
            <input name="comment" id="comment" rows="4" cols="50" class="box"></input>
            <br>
            <button type="submit" class="btn">Submit Assignment</button>
        </form>

</section>





<footer class="footer">

   &copy; copyright @ 2024 by <span>saad</span> | all rights reserved!

</footer>

<!-- custom js file link  -->
<script src="js/script.js"></script>

</body>
</html>
