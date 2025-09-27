<?php
require('dbconnect.php');
$fname = $_POST['fname'];
$lname = $_POST['lname'];
$department = $_POST['department'];
$salary = $_POST['salary'];
$sql = "INSERT INTO employee (fname, lname, department, salary) VALUES ('$fname', '$lname', '$department', '$salary')";
$result = mysqli_query($con, $sql);
if($result) {
    header("Location: index.php");
    exit();
} else {
    echo mysqli_error($con);
}