<?php 

session_start();
if(!isset($_SESSION['username']))
{
    header("location:login.php");
    
}

    $host="localhost"; 
    $courses="root";
    $password="";
    $db="edurecordsdb";
  
    $data = mysqli_connect($host, $courses, $password, $db);
    
    if (!$data) {
        die("Connection failed: " . mysqli_connect_error());
    }
    
    if (isset($_POST['add_course'])) {
        $course_code= mysqli_real_escape_string($data, $_POST['course_code']);
        $course_title= mysqli_real_escape_string($data, $_POST['course_title']);
        $department = mysqli_real_escape_string($data, $_POST['department']);
        $study_mode= mysqli_real_escape_string($data, $_POST['study_mode']);
        
       
        $sql = "INSERT INTO courses (course_code, course_title, department, study_mode) 
                VALUES ('$course_code', '$course_title', '$department', '$study_mode')";
    
        $record = mysqli_query($data, $sql);
    
        if ($record) {
            echo "<script type='text/javascript'>
            alert('Course Records Uploaded Sucessfully')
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
select {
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
          <p class="font-weight-bold">Add Course</p>
        </div>
      <form action="#" method="POST">
      
        <label>Course Code</label>
        <input type="text" placeholder="" name="course_code" required /><br></br>
        <label>Course Title</label>
        <input type="text" placeholder="" name="course_title" required /><br></br>
        <label>Department</label>
        <input type="text" placeholder="" name="department" required/><br></br>
        <label for="t">Study Mode</label>
      <select id="t" name="study_mode" required>
      <option value="Online">Online</option>
      <option value="On-Campus">On-Campus</option>
      </select><br></br>
        <input type="submit" value="Submit" name="add_course" />
      </form>

      </main>
      <!-- End Main -->
    </div>
    <!-- Custom JS -->
    <script src="script.js"></script>
  </body>
</html>
