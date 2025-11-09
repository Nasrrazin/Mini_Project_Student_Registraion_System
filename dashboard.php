<?php include 'conn.php'; ?>
<?php include 'navbar.php'; ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard</title>
    <style>
        body {
            background: #f1f5f9;
            font-family: 'Poppins', sans-serif;
            margin: 0;
            padding: 0;
        }
        .dashboard {
            text-align: center;
            margin-top: 60px;
        }
        .cards {
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
            gap: 30px;
            margin-top: 40px;
        }
        .card {
            background: white;
            border-radius: 12px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
            padding: 30px;
            width: 250px;
            transition: transform 0.3s;
        }
        .card:hover {
            transform: translateY(-5px);
        }
        .card h3 {
            color: #1e293b;
            font-size: 18px;
        }
        .card p {
            font-size: 24px;
            color: #2563eb;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <div class="dashboard">
        <h1>Welcome, Admin 👋</h1>
        <p>Manage faculties, courses, and students efficiently.</p>
        <div class="cards">
            <div class="card">
                <h3>Total Faculties</h3>
                <p>
                    <?php
                    $res = mysqli_query($conn, "SELECT COUNT(*) AS total FROM faculty");
                    echo mysqli_fetch_assoc($res)['total'];
                    ?>
                </p>
            </div>
            <div class="card">
                <h3>Total Courses</h3>
                <p>
                    <?php
                    $res = mysqli_query($conn, "SELECT COUNT(*) AS total FROM course");
                    echo mysqli_fetch_assoc($res)['total'];
                    ?>
                </p>
            </div>
            <div class="card">
                <h3>Total Students</h3>
                <p>
                    <?php
                    $res = mysqli_query($conn, "SELECT COUNT(*) AS total FROM student");
                    echo mysqli_fetch_assoc($res)['total'];
                    ?>
                </p>
            </div>
            <div class="card">
                <h3>Total Class</h3>
                <p>
                    <?php
                    $res = mysqli_query($conn, "SELECT COUNT(*) AS total FROM class");
                    echo mysqli_fetch_assoc($res)['total'];
                    ?>
                </p>
            </div>
        </div>
    </div>
</body>
</html>
