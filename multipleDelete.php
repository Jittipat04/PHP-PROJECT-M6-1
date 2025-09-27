<?php
require('dbconnect.php');
if (!isset($_POST['idcheck']) || !is_array($_POST['idcheck']) || count($_POST['idcheck']) == 0) {
    header("Location: index.php?alert=notselected");
    exit();
}
$id_arr = $_POST['idcheck'];
$multiple_id = implode(",", array_map('intval', $id_arr));

$sql = "DELETE FROM employee WHERE id IN ($multiple_id)";
$result = mysqli_query($con, $sql);

if ($result) {
    $check = mysqli_query($con, "SELECT COUNT(*) AS cnt FROM employee");
    $row = mysqli_fetch_assoc($check);
    if ($row['cnt'] == 0) {
        header("Location: index.php?alert=empty");
    } else {
        header("Location: index.php?alert=deleted");
    }
    exit();
} else {
    echo "เกิดข้อผิดพลาดในการลบข้อมูล: ";
    echo "<a href='index.php'>กลับไปยังหน้าหลัก</a>";
}
?>