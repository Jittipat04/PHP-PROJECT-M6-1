<?php
require('dbconnect.php');

$id = $_GET['idemp'];
$sql = "DELETE FROM employee WHERE id = $id";
$result = mysqli_query($con, $sql);

if ($result) {
    header("Location: index.php");
    exit(0);
} else {
    echo "เกิดข้อผิดพลาดในการลบข้อมูล: " ;
    echo "<a href='index.php'>กลับไปยังหน้าหลัก</a>";
}


?>