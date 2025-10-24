<?php
session_start();
$host="localhost"; 
$student="root";
$password="";
$db="edurecordsdb";

$data = mysqli_connect($host, $student, $password, $db);

if($_GET['student_id']);
{
    $student_id=$_GET['student_id'];
    $sql="DELETE FROM student WHERE id='$student_id'";
    $result=mysqli_query($data,$sql);

    if($result)
    {
        $_SESSION['message']='Student record has deleted sucessfully';
        header("location:view_student.php");
    }
}

?>