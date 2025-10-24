<?php
session_start();
$host="localhost"; 
$courses="root";
$password="";
$db="edurecordsdb";

$data = mysqli_connect($host, $courses, $password, $db);

if($_GET['course_id']);
{
    $course_id=$_GET['course_id'];
    $sql="DELETE FROM courses WHERE id='$course_id'";
    $result2=mysqli_query($data,$sql);

    if($result2)
    {
        $_SESSION['message']='Course has been deleted sucessfully';
        header("location:view_course.php");
    }
}

?>