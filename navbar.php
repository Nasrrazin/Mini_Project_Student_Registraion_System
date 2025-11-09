<!-- navbar.php -->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <style>
        body {
            margin: 0;
            font-family: 'Poppins', sans-serif;
        }
        nav {
            background-color: #1e293b;
            color: white;
            padding: 15px 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        nav h1 {
            font-size: 22px;
            margin: 0;
            color: #38bdf8;
        }
        .nav-links {
            display: flex;
            gap: 20px;
        }
        .nav-links a {
            color: white;
            text-decoration: none;
            font-weight: 500;
            transition: 0.3s;
        }
        .nav-links a:hover {
            color: #38bdf8;
        }
        .logout {
            background-color: #ef4444;
            color: white;
            padding: 6px 12px;
            border-radius: 6px;
            text-decoration: none;
            font-weight: 600;
        }
        .logout:hover {
            background-color: #dc2626;
        }
    </style>
</head>
<body>
    <nav>
        <h1>Student Management System</h1>
        <div class="nav-links">
            <a href="dashboard.php">Dashboard</a>
            <a href="faculty.php">Faculty</a>
            <a href="course.php">Course</a>
            <a href="student.php">Student</a>
            <a href="subject.php">Subject</a>
            <a href="lecturer.php">Lecturer</a>
            <a href="class.php">Class</a>
            <a href="days.php">Days</a>
            <a href="timetable.php">Timetable</a>
            <a class="logout" href="logout.php">Logout</a>
        </div>
    </nav>
</body>
</html>