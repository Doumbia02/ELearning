<!-- C:\xampp\htdocs\iSchool-ELearning-main\iSchool-ELearning-main\ELearning\Student\watchcourse.php-->

<?php
if(!isset($_SESSION)){ 
   session_start(); 
}
include('../dbConnection.php');

if(isset($_SESSION['is_login'])){
  $stuEmail = $_SESSION['stuLogEmail'];
} else {
  echo "<script> location.href='../index.php'; </script>";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta http-equiv="X-UA-Compatible" content="ie=edge">
  <title>Watch Course</title>
  <!-- Bootstrap CSS -->
  <link rel="stylesheet" href="../css/bootstrap.min.css">
  <!-- Font Awesome CSS -->
  <link rel="stylesheet" href="../css/all.min.css">
  <!-- Google Font -->
  <link href="https://fonts.googleapis.com/css?family=Ubuntu" rel="stylesheet">
  <!-- Custom CSS -->
  <link rel="stylesheet" href="../css/stustyle.css">
</head>
<body>

  <div class="container-fluid bg-success p-2">
    <h3>Welcome to Skill_Space</h3>
    <a class="btn btn-danger" href="./myCourse.php">My Courses</a>
  </div>
  
  <div class="container-fluid">
    <div class="row">
      <!-- Lesson Playlist -->
      <div class="col-sm-3 border-right">
        <h4 class="text-center">Lessons</h4>
        <ul id="playlist" class="nav flex-column">
          <?php
            if(isset($_GET['course_id'])){
              $course_id = $_GET['course_id'];
              $sql = "SELECT * FROM lesson WHERE course_id = '$course_id'";
              $result = $conn->query($sql);
              if($result->num_rows > 0){
                while($row = $result->fetch_assoc()){
                  // Output each lesson as an <li> with a movieurl attribute.
                  echo '<li class="nav-item border-bottom py-2" movieurl="' . $row['lesson_link'] . '" style="cursor: pointer;">' . $row['lesson_name'] . '</li>';
                }
              }
            }
          ?>
        </ul>
      </div>
      <!-- Video Display -->
      <div class="col-sm-8">
        <video id="videoarea" src="" class="mt-5 w-75 ml-2" controls>
          Your browser does not support the video tag.
        </video>
      </div>
    </div>
  </div>

  <!-- Jquery and Bootstrap JavaScript -->
  <script type="text/javascript" src="../js/jquery.min.js"></script>
  <script type="text/javascript" src="../js/popper.min.js"></script>
  <script type="text/javascript" src="../js/bootstrap.min.js"></script>
  <!-- Font Awesome JS -->
  <script type="text/javascript" src="../js/all.min.js"></script>
  <!-- Custom JavaScript -->
  <script type="text/javascript" src="../js/custom.js"></script>
  
  <!-- Inline Script to handle lesson clicks -->
  <script>
    $(document).ready(function(){
      // When a lesson list item is clicked, update the video source
      $('#playlist li').on('click', function(){
        var videoURL = $(this).attr('movieurl');
        // Update the src of the video element
        $('#videoarea').attr('src', videoURL);
        // Reload and optionally play the video
        var video = document.getElementById('videoarea');
        video.load();
        // Uncomment the next line if you want the video to auto-play
        // video.play();
      });
    });
  </script>

</body>
</html>
