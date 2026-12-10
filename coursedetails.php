<!-- C:\xampp\htdocs\iSchool-ELearning-main\iSchool-ELearning-main\ELearning\coursedetails.php-->
<?php
// coursedetails.php
session_start();
include('./dbConnection.php');
// Include the header (make sure the path is correct)
include('./mainInclude/header.php');
?>

<!-- Banner -->
<div class="container-fluid bg-dark">
  <div class="row">
    <img src="./image/coursebanner.jpg" alt="courses" style="height:200px; width:100%; object-fit:cover; box-shadow:10px;" />
  </div>
</div>

<div class="container mt-5">
  <?php
    if (isset($_GET['course_id'])) {
      $course_id = $_GET['course_id'];
      $_SESSION['course_id'] = $course_id;
      // Query to retrieve the selected course
      $sql = "SELECT * FROM course WHERE course_id = '$course_id'";
      $result = $conn->query($sql);

      if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
          echo '
          <div class="row">
            <div class="col-md-4">
              <img src="'.str_replace('..', '.', $row['course_img']).'" class="card-img-top" alt="course image" />
            </div>
            <div class="col-md-8">
              <div class="card-body">
                <h5 class="card-title">Course Name: '.$row['course_name'].'</h5>
                <p class="card-text">Description: '.$row['course_desc'].'</p>
                <p class="card-text">Duration: '.$row['course_duration'].'</p>
                <p class="card-text d-inline">
                  Price: <small><del>&#8377 '.$row['course_original_price'].'</del></small>
                  <span class="font-weight-bolder">&#8377 '.$row['course_price'].'</span>
                </p>
                <!-- Note the Student/ prefix in the link -->
                <a href="Student/watchcourse.php?course_id='.$row['course_id'].'" class="btn btn-primary text-white font-weight-bolder float-right">
                  Start
                </a>
              </div>
            </div>
          </div>';
        }
      }
    }
  ?>
</div>

<!-- Lesson List -->
<div class="container">
  <div class="row">
    <?php 
      if (isset($course_id)) {
        $sql = "SELECT * FROM lesson WHERE course_id = '$course_id'";
        $result = $conn->query($sql);

        if ($result && $result->num_rows > 0) {
          echo '
          <table class="table table-bordered table-hover">
            <thead>
              <tr>
                <th scope="col">Lesson No.</th>
                <th scope="col">Lesson Name</th>
              </tr>
            </thead>
            <tbody>';
          
          $num = 0;
          while ($row = $result->fetch_assoc()) {
            $num++;
            echo '<tr>
                    <th scope="row">'.$num.'</th>
                    <td>'.$row["lesson_name"].'</td>
                  </tr>';
          }
          echo '
            </tbody>
          </table>';
        }
      }
    ?>
  </div>
</div>

<?php 
include('./mainInclude/footer.php'); 
?>
