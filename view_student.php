<?php 

session_start();
error_reporting(0);
if(!isset($_SESSION['username']))
{
    header("location:login.php");
    
}


        $host="localhost"; 
        $student="root";
        $password="";
        $db="edurecordsdb";

        $data = mysqli_connect($host, $student, $password, $db);
        
        $sql="SELECT * FROM student";
        
        $result=mysqli_query($data,$sql);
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
    <style>
#ts {
  font-family: Arial, Helvetica, sans-serif;
  border-collapse: collapse;
  width: 100%;
}

#ts td, #ts th {
  border: 1px solid #ddd;
  padding: 8px;
}

#ts tr:nth-child(even){background-color: #f2f2f2;}

#ts tr:hover {background-color: #ddd;}

#ts th {
  padding-top: 12px;
  padding-bottom: 12px;
  text-align: left;
  background-color: #00003f;
  color: white;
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
          <p class="font-weight-bold">Students Records</p>
        </div>
        <div>
          <?php 
          if($_SESSION['message'])
          {
            echo $_SESSION['message'];
          }
          unset($_SESSION['message']);
          ?>
        </div>
        <table id="ts">
  <tr>
    <th>Firstname</th>
    <th>Lastname</th>
    <th>Email</th>
    <th>Contact Number</th>
    <th>Degree</th>
    <th>Enrollment</th>
    <th>CGPA</th>
    <th>Delete</th>
    <th>Update</th>

  </tr>
  <?php
  while($info=$result->fetch_assoc())
  {

  ?>
  <tr>
    <td>
        <?php echo "{$info['firstname']}"; ?>
    </td>
    <td>
    <?php echo "{$info['lastname']}"; ?>
    </td>
    <td>
    <?php echo "{$info['email']}"; ?>
    </td>
    <td>
    <?php echo "{$info['contact_no']}"; ?>
    </td>
    <td>
    <?php echo "{$info['degree']}"; ?>
   </td>
    <td>
    <?php echo "{$info['enrollment_date']}"; ?>
    </td>
    <td>
    <?php echo "{$info['cgpa']}"; ?>
    </td>
    <td>
    <?php echo "<a onClick=\" javascript:return confirm('Are you sure to delete it?');\"
    href='delete.php?student_id={$info['id']}'>Delete</a>"; ?>
    </td>
    <td>
    <?php echo "<a href='update_student.php?id_s={$info['id']}'>Update</a>"; ?>
    </td>
  </tr>
 <?php
  }
  ?>
</table>

      </main>
      <!-- End Main -->

    </div>
    <!-- Custom JS -->
    <script src="script.js"></script>
  </body>
</html>