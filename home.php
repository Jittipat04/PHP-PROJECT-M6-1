<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ระบบจัดการข้อมูลพนักงาน</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Mitr:wght@200;300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            background-color: #f0f2f5;
            font-family: 'Mitr', sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
        }
        .main-container {
            background-color: #ffffff;
            border-radius: 20px;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
            padding: 3rem;
            text-align: center;
            max-width: 800px;
            width: 90%;
            transition: transform 0.3s ease-in-out;
        }
        .main-container:hover {
            transform: translateY(-5px);
        }
        h1 {
            color: #333;
            font-weight: 500;
            margin-bottom: 0.5rem;
        }
        p.lead {
            color: #666;
            margin-bottom: 2.5rem;
            font-weight: 300;
        }
        .action-card {
            background-color: #f8f9fa;
            border-radius: 15px;
            padding: 2rem;
            margin-bottom: 1.5rem;
            border: 1px solid #e9ecef;
            transition: all 0.3s ease;
        }
        .action-card:hover {
            border-color: #0d6efd;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.07);
        }
        .action-card h3 {
            font-weight: 400;
            color: #212529;
        }
        .btn-custom {
            font-size: 1.1rem;
            font-weight: 400;
            padding: 0.75rem 1.5rem;
            border-radius: 50px;
            letter-spacing: 0.5px;
            transition: all 0.3s ease;
            box-shadow: 0 4px 6px rgba(50,50,93,.11), 0 1px 3px rgba(0,0,0,.08);
        }
        .btn-primary-custom {
            background-color: #0d6efd;
            border-color: #0d6efd;
            color: #fff;
        }
        .btn-primary-custom:hover {
            background-color: #0b5ed7;
            border-color: #0a58ca;
            transform: translateY(-2px);
        }
        .btn-success-custom {
            background-color: #198754;
            border-color: #198754;
            color: #fff;
        }
        .btn-success-custom:hover {
            background-color: #157347;
            border-color: #146c43;
            transform: translateY(-2px);
        }
    </style>
</head>
<body>
    <div class="main-container">
        <h1>PALM Company</h1>
        <p class="lead">ระบบจัดการข้อมูลพนักงาน</p>

        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="action-card">
                    <h3>ดูข้อมูลพนักงานทั้งหมด</h3>
                    <a href="index.php" class="btn btn-primary-custom btn-custom">
                        จัดการข้อมูลพนักงาน
                    </a>
                </div>
            </div>
            <div class="col-lg-8">
                <div class="action-card">
                    <h3>เพิ่มข้อมูลพนักงานใหม่</h3>
                    <a href="insertForm.php" class="btn btn-success-custom btn-custom">
                        เพิ่มพนักงานใหม่
                    </a>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>