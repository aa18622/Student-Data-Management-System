<?php 

session_start();
if(!isset($_SESSION['username']))
{
    header("location:login.php");
    
}

    $host="localhost"; 
    $student="root";
    $password="";
    $db="edurecordsdb";
  
    $data = mysqli_connect($host, $student, $password, $db);
    
    if (!$data) {
        die("Connection failed: " . mysqli_connect_error());
    }
    
    if (isset($_POST['add_student'])) {
        $firstname = mysqli_real_escape_string($data, $_POST['firstname']);
        $lastname = mysqli_real_escape_string($data, $_POST['lastname']);
        $email = mysqli_real_escape_string($data, $_POST['email']);
        $contact_no = mysqli_real_escape_string($data, $_POST['contact_no']);
        $degree = mysqli_real_escape_string($data, $_POST['degree']);
        $enrollment_date = mysqli_real_escape_string($data, $_POST['enrollment_date']);
        $cgpa = mysqli_real_escape_string($data, $_POST['cgpa']);
    
        $sql = "INSERT INTO student (firstname, lastname, email, contact_no, degree, enrollment_date, cgpa) 
                VALUES ('$firstname', '$lastname', '$email', '$contact_no', '$degree','$enrollment_date', '$cgpa')";
    
        $result = mysqli_query($data, $sql);
    
        if ($result) {
            echo "<script type='text/javascript'>
            alert('Student Records Uploaded Sucessfully')
            </script";
        } else {
            echo "Upload Failed: " . mysqli_error($data);
        }
    }
    
    mysqli_close($data);
    
   
?>



<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1.0">
    <title>Admin Dashboard</title>

    <!-- Montserrat Font -->
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@100;200;300;400;500;600;700;800;900&display=swap" rel="stylesheet">

    <!-- Material Icons -->
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons+Outlined" rel="stylesheet">

    <!-- Custom CSS -->
    <link rel="stylesheet" href="adminstyle.css">

  </head>
  <style>
input {
  width: 100%;
  padding: 12px 20px;
  margin: 8px 0;
  display: inline-block;
  border: 1px solid #ccc;
  border-radius: 4px;
  box-sizing: border-box;
}

input[type=submit] {
    background-color: #b8860b;
    width: 10%;
    color: white;
    padding: 10px 25px;
    border: none;
    border-radius: 5px;
    font-size: 14px;
    font-weight: bold;
    cursor: pointer;
}


</style>
  <body>
 
    <div class="grid-container">

      <!-- Header -->
      <header class="header">
        <div class="menu-icon" onclick="openSidebar()">
          <span class="material-icons-outlined">menu</span>
        </div>
        <div class="header-left">
        <a href="adminhome.php"><img src="Images/EDURecord_Logo.png" alt="EDURecord"></a>
        </div>
        <div class="header-right">
        <button onclick="window.location.href='logout.php';">
      Logout
    </button>
        </div>
      </header>
      <!-- End Header -->

      <!-- Sidebar -->
      <aside id="sidebar">
        <div class="sidebar-title">
          <span class="material-icons-outlined" onclick="closeSidebar()">close</span>
        </div>

        <ul class="sidebar-list">
          <li class="sidebar-list-item">
            <a href="adminhome.php">
              <span class="material-icons-outlined">dashboard</span> Dashboard
            </a>
          </li>
          <li class="sidebar-list-item">
            <a href="add_student.php">
              <span class="material-icons-outlined">person_add</span> Add Student
            </a>
          </li>
          <li class="sidebar-list-item">
            <a href="view_student.php">
              <span class="material-icons-outlined">view_list</span> View Student Records
            </a>
          </li>
          <li class="sidebar-list-item">
            <a href="add_teacher.php">
              <span class="material-icons-outlined">person_add</span> Add Teacher
            </a>
          </li>
          <li class="sidebar-list-item">
            <a href="view_teacher.php">
              <span class="material-icons-outlined">view_list</span> View Teacher Records
            </a>
          </li>
          <li class="sidebar-list-item">
            <a href="add_course.php">
              <span class="material-icons-outlined">add_box</span> Add Course
            </a>
          </li>
          <li class="sidebar-list-item">
            <a href="view_course.php">
              <span class="material-icons-outlined">view_list</span> View Courses
            </a>
          </li>
        </ul>
      </aside>
      <!-- End Sidebar -->

      <!-- Main -->
      <main class="main-container">
      <div class="main-title">
          <p class="font-weight-bold">Add Student</p>
        </div>
      <form action="#" method="POST">
        <label>First Name</label>
        <input type="text" placeholder="" name="firstname"  required/><br></br>
        <label>Last Name</label>
        <input type="text" placeholder="" name="lastname" required /><br></br>
        <label>Email</label>
        <input type="email" placeholder="" name="email"  required/><br></br>
        <label>Contact Number</label>
        <input type="tel" placeholder="" name="contact_no" required /><br></br>
        <label>Degree</label>
        <input type="text" placeholder="" name="degree" required /><br></br>
        <label>Enrollment Date</label>
        <input type="date" placeholder="" name="enrollment_date" required /><br></br>
        <label>CGPA</label>
        <input type="number" placeholder="" step="0.01" id="cgpa" name="cgpa" min="0" max="4" required><br></br>
        <input type="submit" value="Submit" name="add_student" />
      </form>

      </main>
      <!-- End Main -->
    </div>
    <!-- Custom JS -->
    <script src="script.js"></script>
  </body>
</html>


