<?php
session_start();
$host="localhost"; 
$teacher="root";
$password="";
$db="edurecordsdb";

$data = mysqli_connect($host, $teacher, $password, $db);

if($_GET['teacher_id']);
{
    $teacher_id=$_GET['teacher_id'];
    $sql="DELETE FROM teacher WHERE id='$teacher_id'";
    $result2=mysqli_query($data,$sql);

    if($result2)
    {
        $_SESSION['message']='Teacher record has deleted sucessfully';
        header("location:view_teacher.php");
    }
}

?>