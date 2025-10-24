<?php 

session_start();
if(!isset($_SESSION['username']))
{
    header("location:login.php");
    
}

    $host = "localhost";
    $student = "root";
    $password = "";
    $db = "edurecordsdb";
    
    $data = mysqli_connect($host, $student, $password, $db);
    
    $student_id = $_GET['id_s'];
    $sql = "SELECT * FROM student WHERE id='$student_id'";
    $result = mysqli_query($data, $sql);
    $record = $result->fetch_assoc();
    
    if(isset($_POST['update_student'])) {
        $firstname = $_POST['firstname'];
        $lastname = $_POST['lastname'];
        $email = $_POST['email'];
        $contact_no = $_POST['contact_no'];
        $degree = $_POST['degree'];
        $enrollment_date = $_POST['enrollment_date'];
        $cgpa = $_POST['cgpa'];
    
       
        $query = "UPDATE student SET firstname='$firstname', lastname='$lastname', email='$email',
                  contact_no='$contact_no', degree='$degree', enrollment_date='$enrollment_date', cgpa='$cgpa'
                  WHERE id = '$student_id'"; 
        $record2 = mysqli_query($data, $query);

        if($record2)
        {
          header("location:view_student.php");
        }
    }
    
?>



<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1.0">
    <title>Dashboard</title>

    <!-- Montserrat Font -->
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@100;200;300;400;500;600;700;800;900&display=swap" rel="stylesheet">

    <!-- Material Icons -->
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons+Outlined" rel="stylesheet">

    <!-- Custom CSS -->
    <link rel="stylesheet" href="adminstyle.css">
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
</head>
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
          <p class="font-weight-bold">Update Student Records</p>
        </div>
      <form action="#" method="POST">
        <label>First Name</label>
        <input type="text" placeholder="" name="firstname" required value="<?php echo"{$record['firstname']}";?>"/><br></br>
        <label>Last Name</label>
        <input type="text" placeholder="" name="lastname" required value="<?php echo"{$record['lastname']}";?>" /><br></br>
        <label>Email</label>
        <input type="email" placeholder="" name="email" required value="<?php echo"{$record['email']}";?>"/><br></br>
        <label>Contact Number</label>
        <input type="number" placeholder="" name="contact_no" required value="<?php echo"{$record['contact_no']}";?>" /><br></br>
        <label>Degree</label>
        <input type="text" placeholder="" name="degree" required value="<?php echo"{$record['degree']}";?>" /><br></br>
        <label>Enrollment Date</label>
        <input type="date" placeholder="" name="enrollment_date" required value="<?php echo"{$record['enrollment_date']}";?>" /><br></br>
        <label>CGPA</label>
        <input type="number" placeholder="" step="0.01" id="cgpa" name="cgpa" min="0" max="4" required value="<?php echo"{$record['cgpa']}";?>"/><br></br>
        <input type="submit" value="Submit" name="update_student" />
      </form>

      </main>
      <!-- End Main -->

    </div>
    <!-- Custom JS -->
    <script src="script.js"></script>
  </body>
</html>