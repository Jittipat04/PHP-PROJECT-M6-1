<?php
require('dbconnect.php');

if (!isset($_GET["id"]) || !is_numeric($_GET["id"])) {
    die("<h3 style='color:red;'>ไม่พบรหัสพนักงานที่ต้องการแก้ไข</h3>");
}
$id = intval($_GET["id"]);
$sql = "SELECT * FROM employee WHERE id = $id";
$result = mysqli_query($con, $sql);
if (!$result || mysqli_num_rows($result) == 0) {
    die("<h3 style='color:red;'>ไม่พบข้อมูลพนักงานที่ต้องการแก้ไข</h3>");
}
$row = mysqli_fetch_assoc($result);

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>แก้ไขข้อมูลพนักงาน</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Mitr:wght@200;300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            background: #f7f7f7;
            font-family: 'Mitr', 'Segoe UI', 'Prompt', Arial, sans-serif;
            color: #222;
        }
        h1, h2, h3, h4, h5, h6, .btn, .form-control, label {
            font-family: 'Mitr', 'Segoe UI', 'Prompt', Arial, sans-serif !important;
            font-weight: 400 !important;
        }
        label.fs-4 {
            font-weight: 400;
        }
        h1.text-center {
            font-weight: 400;
        }
        .container {
            background: #fff;
            border-radius: 18px;
            box-shadow: 0 2px 24px 0 rgba(0,0,0,0.06);
            padding: 2.2rem 2.2rem 2rem 2.2rem;
            margin-top: 1.5rem;
            max-width: 500px;
        }
        .form-control, .btn {
            border-radius: 10px;
            font-size: 1.01rem;
            padding-top: 0.32rem;
            padding-bottom: 0.32rem;
            padding-left: 1.1rem;
            padding-right: 1.1rem;
        }
        .btn {
            font-weight: 400;
            border-width: 1px;
            letter-spacing: 0.5px;
        }
        .btn-primary {
            background: #222;
            border: none;
        }
        .btn-primary:hover {
            background: #444;
        }
        .btn-danger {
            background: #e74c3c;
            border: none;
        }
        .btn-danger:hover {
            background: #c0392b;
        }
        .btn-success {
            background: #27ae60;
            border: none;
        }
        .btn-success:hover {
            background: #219150;
        }
        label.fs-4 {
            font-weight: 500;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1 class="text-center mb-4">แบบฟรอมแก้ไขข้อมูลพนักงาน</h1>
        <form action="updateData.php" method="post">
            <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
            <div class="form-group my-3">
                <label for="firstname" class="fs-4">ชื่อ</label>
                <input type="text" name="fname" class="form-control" id="firstname" value="<?php echo $row['fname']; ?>" required>
            </div>
            <div class="form-group my-3">
                <label for="lastname" class="fs-4">นามสกุล</label>
                <input type="text" name="lname" class="form-control" id="lastname" value="<?php echo $row['lname']; ?>" required>
            </div>
            <div class="form-group my-3">
                <label for="department" class="fs-4">แผนก</label>
                <input type="text" name="department" class="form-control" id="department" value="<?php echo $row['department']; ?>" required>
            </div>
            <div class="form-group my-3">
                <label for="salary" class="fs-4">เงินเดือน</label>
                <input type="text" name="salary" class="form-control" id="salary" value="<?php echo $row['salary']; ?>" required>
            </div>
            <div class="text-center d-flex gap-2 flex-wrap justify-content-center mt-4">
                <input type="submit" value="อัปเดตข้อมูล" class="btn btn-success btn-sm" style="min-width:100px;">
                <input type="reset" value="ล้างข้อมูล" class="btn btn-danger btn-sm" style="min-width:100px;">
                <a href="home.php" class="btn btn-primary btn-sm" style="min-width:100px;">กลับหน้าแรก</a>
            </div>
        </form>
    </div>
</body>
</html>