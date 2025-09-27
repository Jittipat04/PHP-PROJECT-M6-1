<?php
require('dbconnect.php');

if (!isset($_POST['id'])) {
    die("<h3 style='color:red;'>ไม่พบรหัสพนักงานที่ต้องการอัปเดต</h3>");
}
$id = intval($_POST['id']);

$fname = $_POST['fname'];
$lname = $_POST['lname'];
$department = $_POST['department'];
$salary = $_POST['salary'];


$fname = mysqli_real_escape_string($con, $_POST['fname']);
$lname = mysqli_real_escape_string($con, $_POST['lname']);
$department = mysqli_real_escape_string($con, $_POST['department']);
$salary = mysqli_real_escape_string($con, $_POST['salary']);
$sql = "UPDATE employee SET fname='$fname', lname='$lname', department='$department', salary='$salary' WHERE id=$id";
$result = mysqli_query($con, $sql);
if ($result) {
    header("Location: index.php?update=success");
    exit();
} else {
    echo "<h3 style='color:red;'>เกิดข้อผิดพลาดในการอัปเดตข้อมูล: " . mysqli_error($con) . "</h3>";
    echo "<a href='index.php'>กลับไปยังหน้าหลัก</a>";
}
?>