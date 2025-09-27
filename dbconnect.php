<?php
$con = mysqli_connect("localhost", "root", "", "mydata");
if (!$con) {
	die("<h3 style='color:red;'>ไม่สามารถเชื่อมต่อฐานข้อมูลได้: " . mysqli_connect_error() . "</h3>");
}
?>