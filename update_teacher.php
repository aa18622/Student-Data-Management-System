<?php 

session_start();
if(!isset($_SESSION['username']))
{
    header("location:login.php");
    
}

    $host = "localhost";
    $teacher = "root";
    $password = "";
    $db = "edurecordsdb";
    
    $data = mysqli_connect($host, $teacher, $password, $db);
    
    $teacher_id = $_GET['id_t'];
    $sql = "SELECT * FROM teacher WHERE id='$teacher_id'";
    $result = mysqli_query($data, $sql);
    $record = $result->fetch_assoc();
    
    if(isset($_POST['update_teacher'])) {
        $title = $_POST['title'];
        $firstname = $_POST['firstname'];
        $lastname = $_POST['lastname'];
        $deapartment = $_POST['department'];
        $contact_no = $_POST['contact_no'];
        $email = $_POST['email'];

    
       
        $query = "UPDATE teacher SET title='$title', firstname='$firstname', lastname='$lastname',
                  contact_no='$contact_no',  email='$email'
                  WHERE id = '$teacher_id'"; 
    
        $record2 = mysqli_query($data, $query);

        if($record2)
        {
          header("location:view_teacher.php");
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
          <p class="font-weight-bold">Update Teacher Records</p>
        </div>
        <form action="#" method="POST">
      <label for="t">Title:</label>
      <select id="t" name="title">
    <option value="Mr" <?php echo ($record['title'] == 'Mr') ? 'selected' : ''; ?>>Mr</option>
    <option value="Mrs" <?php echo ($record['title'] == 'Mrs') ? 'selected' : ''; ?>>Mrs</option>
    <option value="Miss" <?php echo ($record['title'] == 'Miss') ? 'selected' : ''; ?>>Miss</option>
    <option value="Dr" <?php echo ($record['title'] == 'Dr') ? 'selected' : ''; ?>>Dr</option>
    <option value="Prof" <?php echo ($record['title'] == 'Prof') ? 'selected' : ''; ?>>Prof</option>
    </select><br></br>

        <label>First Name</label>
        <input type="text" placeholder="" name="firstname" value="<?php echo"{$record['firstname']}";?>" /><br></br>
        <label>Last Name</label>
        <input type="text" placeholder="" name="lastname" value="<?php echo"{$record['lastname']}";?>" /><br></br>
        <label>Department</label>
        <input type="text" placeholder="" name="department" value="<?php echo"{$record['department']}";?>" /><br></br>
        <label>Contact Number</label>
        <input type="tel" placeholder="" name="contact_no" value="<?php echo"{$record['contact_no']}";?>" /><br></br>
        <label>Email</label>
        <input type="email" placeholder="" name="email" value="<?php echo"{$record['email']}";?>" /><br></br>
        <input type="submit" value="Submit" name="update_teacher" />
      </form>

      </main>
      <!-- End Main -->

    </div>
    <!-- Custom JS -->
    <script src="script.js"></script>
  </body>
</html>