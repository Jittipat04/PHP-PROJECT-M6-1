<?php
require('dbconnect.php');
$sql = "SELECT * FROM employee ORDER BY fname ASC";
$result = mysqli_query($con, $sql);
$count = mysqli_num_rows($result);
$order = 1;
if (!$result) {
    die("<h3 style='color:red;'>เกิดข้อผิดพลาดในการดึงข้อมูล: " . mysqli_error($con) . "</h3>");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ข้อมูลพนักงาน</title>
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
        h1, h2, h3, h4, h5, h6, .btn, .form-control, label, th, td, .alert {
            font-family: 'Mitr', 'Segoe UI', 'Prompt', Arial, sans-serif !important;
        }
        .container {
            background: #fff;
            border-radius: 18px;
            box-shadow: 0 2px 24px 0 rgba(0,0,0,0.06);
            padding: 2.2rem 2.2rem 2rem 2.2rem;
            margin-top: 1.5rem;
            max-width: 1200px;
        }
        h2 {
            font-weight: 400;
            letter-spacing: 1px;
        }
        .table {
            background: #fff;
            border-radius: 14px;
            overflow: hidden;
            margin-bottom: 0;
            font-size: 1.08rem;
        }
        .table thead {
            background: #f0f0f0;
        }
        .table th, .table td {
            vertical-align: middle;
            border: none;
        }
        .table th {
            font-weight: 400;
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
        .btn-warning {
            background: #f7b731;
            border: none;
            color: #222;
        }
        .btn-warning:hover {
            background: #f5cd79;
            color: #222;
        }
        .btn-success {
            background: #27ae60;
            border: none;
        }
        .btn-success:hover {
            background: #219150;
        }
        .alert {
            border-radius: 8px;
            font-size: 1rem;
        }
        .form-control:focus {
            box-shadow: 0 0 0 2px #eaeaea;
            border-color: #eaeaea;
        }
        label.fs-4, label.fs-5 {
            font-weight: 400;
        }
        @media (max-width: 900px) {
            .container { padding: 1rem; max-width: 100vw; }
            .table th, .table td { font-size: 0.97rem; }
        }
    </style>
</head>
<body>
    <div class="container text-center">
        <?php if (isset($_GET['update']) && $_GET['update'] === 'success') { ?>
            <div class="alert alert-success" id="update-success-alert">อัปเดตข้อมูลพนักงานเรียบร้อยแล้ว</div>
        <?php } ?>
        <?php if (isset($_GET['alert']) && $_GET['alert'] === 'deleted') { ?>
            <div class="alert alert-success" id="delete-success-alert">ลบข้อมูลเรียบร้อยแล้ว</div>
        <?php } ?>
    <h2 class="mb-4">ข้อมูลพนักงานทั้งหมด</h2>
    <hr style="border-color:#eee;">
        <?php if ($count > 0) { ?>
        <form action="searchData.php" method="post">
            <label for="" class="fs-4">ค้นหาพนักงาน</label>
            <input type="text" name="empname" class="form-control" placeholder="ป้อนชื่อพนักงาน">
            <input type="submit" value="ค้นหา" class="btn btn-primary my-2" style="min-width:120px;">
        </form>
        <?php } ?>
        <?php if ($count == 0) { ?>
            <div class="alert alert-danger">ไม่พบข้อมูลพนักงาน</div>
        <?php } else { ?>
        <form action="multipleDelete.php" method="post" id="multiDeleteForm" onsubmit="return confirm('คุณต้องการลบข้อมูลพนักงานที่เลือกทั้งหมดใช่หรือไม่?');">
            <table class="table table-hover">
                <thead class="table-dark">
                    <tr>
                        <th>ลำดับ</th>
                        <th>ชื่อ</th>
                        <th>นามสกุล</th>
                        <th>แผนกงาน</th>
                        <th>ระดับเงินเดือน</th>
                        <th>แก้ไขข้อมูล</th>
                        <th>ลบข้อมูลพนักงาน</th>
                        <th>ลบหลายรายการ</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($row = mysqli_fetch_object($result)) { ?>
                        <tr>
                            <td><?php echo $order++; ?></td>
                            <td><?php echo $row->fname; ?></td>
                            <td><?php echo $row->lname; ?></td>
                            <td><?php echo $row->department; ?></td>
                            <td><?php echo $row->salary; ?> บาท</td>
                            <td>
                                <a href="#" class="btn btn-warning" onclick="return confirmEdit(<?php echo $row->id; ?>)">แก้ไขข้อมูล</a>
                            </td>
                            <td>
                                <a href="deleteQueryString.php?idemp=<?php echo $row->id; ?>" class="btn btn-danger" onclick="return confirm('คุณต้องการลบข้อมูลพนักงานใช่หรือไม่?');">ลบข้อมูล</a>
                            </td>
                            <td>
                                <input type="checkbox" name="idcheck[]" value="<?php echo $row->id; ?>" class="form-check-input">
                            </td>
                        </tr>
                    <?php }?>
                </tbody>
            </table>
            <div class="d-flex justify-content-center gap-2 mt-3 flex-wrap">
                    <a href="insertForm.php" class="btn btn-primary btn-sm" style="min-width:100px;">บันทึกข้อมูลพนักงาน</a>
                    <button type="submit" class="btn btn-danger btn-sm" style="min-width:100px;">ลบข้อมูลหลายรายการ</button>
                    <button type="button" class="btn btn-success btn-sm" onclick="checkAll()" style="min-width:80px;">เลือกทั้งหมด</button>
                    <button type="button" class="btn btn-warning btn-sm" onclick="uncheckAll()" style="min-width:80px;">ยกเลิกเลือก</button>
            </div>
        </form>
        <?php } ?>
    </div>
    <script>
    window.addEventListener('DOMContentLoaded', function() {
        var updateAlert = document.getElementById('update-success-alert');
        if (updateAlert) {
            setTimeout(function() {
                updateAlert.style.display = 'none';
            }, 2000);
        }
        var deleteAlert = document.getElementById('delete-success-alert');
        if (deleteAlert) {
            setTimeout(function() {
                deleteAlert.style.display = 'none';
            }, 2000);
        }
    });
    function checkAll() {
        var checkboxes = document.querySelectorAll('input[name="idcheck[]"]');
        checkboxes.forEach(function(checkbox) {
            checkbox.checked = true;
        });
    }
    function uncheckAll() {
        var checkboxes = document.querySelectorAll('input[name="idcheck[]"]');
        checkboxes.forEach(function(checkbox) {
            checkbox.checked = false;
        });
    }
    function confirmEdit(id) {
        if (confirm('คุณต้องการแก้ไขข้อมูลพนักงานนี้ใช่หรือไม่?')) {
            window.location.href = 'editForm.php?id=' + id;
        }
        return false;
    }
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js" integrity="sha384-ndDqU0Gzau9qJ1lfW4pNLlhNTkCfHzAVBReH9diLvGRem5+R9g2FzA8ZGN954O5Q" crossorigin="anonymous"></script>
</body>
<div class="d-flex justify-content-center gap-2 mt-3 flex-wrap">
    <a href="home.php" class="btn btn-secondary btn-sm" style="min-width:100px;">กลับหน้าหลัก</a>
</div>
</html>