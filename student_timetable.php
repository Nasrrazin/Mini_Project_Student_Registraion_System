<?php
include 'conn.php';
session_start();

// Ensure the student is logged in
if (!isset($_SESSION['student_id'])) {
    header("Location: login.php");
    exit;
}

// Fetch student info
$student_id = $_SESSION['student_id'];
$student_query = mysqli_query($conn, "SELECT * FROM student WHERE student_id = '$student_id'");
$student = mysqli_fetch_assoc($student_query);
$student_class = $student['class'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>My Timetable</title>
<style>
body {
    font-family: "Poppins", sans-serif;
    margin: 0;
    padding: 0;
    background: #f0f2f5;
}

/* --- NAVBAR --- */
nav {
    width: 100%;
    background: #1e3a8a;
    color: #fff;
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 15px 40px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.3);
    position: fixed;
    top: 0;
    z-index: 100;
}
nav .logo { 
    font-size: 20px; 
    font-weight: 600; 
    color: #93c5fd; 
}
.nav-right {
    display: flex;
    align-items: center;
    gap: 25px;
}
nav a {
    color: #fff;
    text-decoration: none;
    font-weight: 500;
    transition: color 0.3s;
}
nav a:hover {
    color: #93c5fd;
}
nav .logout {
    background: #ef4444;
    color: #fff;
    padding: 8px 16px;
    border-radius: 6px;
    text-decoration: none;
    font-weight: 500;
    transition: background 0.3s;
}
nav .logout:hover {
    background: #dc2626;
}

/* --- CONTAINER --- */
.container {
    max-width: 1000px;
    margin: 120px auto;
    padding: 30px;
    background: #fff;
    border-radius: 15px;
    box-shadow: 0 8px 25px rgba(0,0,0,0.1);
    animation: fadeIn 0.5s ease-in-out;
}
@keyframes fadeIn { 
    from { opacity:0; transform:translateY(20px);} 
    to { opacity:1; transform:translateY(0);} 
}
h2 { 
    color: #1e3a8a; 
    text-align: center; 
    margin-bottom: 20px; 
}

/* --- TABLE --- */
table { 
    width: 100%; 
    border-collapse: collapse; 
    margin-bottom: 20px; 
}
th, td { 
    text-align: center; 
    padding: 12px; 
    border-bottom: 1px solid #ddd; 
}
th { 
    background: #2563eb; 
    color: #fff; 
}
tr:hover {
    background: #f9fafb;
}

/* --- BUTTON --- */
.back-btn {
    display: inline-block;
    background: #2563eb;
    color: white;
    padding: 10px 18px;
    border-radius: 8px;
    text-decoration: none;
    font-weight: 500;
    transition: background 0.3s;
    margin-bottom: 20px;
}
.back-btn:hover {
    background: #1d4ed8;
}
</style>
</head>

<body>

<!-- NAVBAR -->
<nav>
    <div class="logo">Student Portal</div>
    <div class="nav-right">
        <a href="student_dashboard.php">Dashboard</a>
        <a href="logout.php" class="logout">Logout</a>
    </div>
</nav>

<div class="container">
    <h2>Your Class Timetable (<?= htmlspecialchars($student_class) ?>)</h2>

    <!-- Back Button -->
    <div style="text-align: left; margin-bottom: 20px;">
        <a href="student_dashboard.php" class="back-btn">← Back to Dashboard</a>
    </div>

    <table>
        <tr>
            <th>Day</th>
            <th>Course</th>
            <th>Lecturer</th>
            <th>Subject</th>
            <th>Class</th>
            <th>Start Time</th>
            <th>End Time</th>
        </tr>

        <?php
        // Fetch timetable only for this student's class
        $timetables = mysqli_query($conn, "
            SELECT d.day_name, c.course_name, l.lecturer_name, s.subject_name, cl.class_name, 
                   t.start_time, t.end_time
            FROM timetable t
            LEFT JOIN days d ON t.day_id = d.day_id
            LEFT JOIN course c ON t.course_id = c.course_id
            LEFT JOIN lecturer l ON t.lecturer_id = l.lect_id
            LEFT JOIN subject s ON t.subject_id = s.subject_id
            LEFT JOIN class cl ON t.class_id = cl.class_id
            WHERE cl.class_name = '$student_class'
            ORDER BY t.day_id, t.start_time
        ");

        if (mysqli_num_rows($timetables) > 0) {
            while ($row = mysqli_fetch_assoc($timetables)) {
                echo "<tr>
                    <td>{$row['day_name']}</td>
                    <td>{$row['course_name']}</td>
                    <td>{$row['lecturer_name']}</td>
                    <td>{$row['subject_name']}</td>
                    <td>{$row['class_name']}</td>
                    <td>{$row['start_time']}</td>
                    <td>{$row['end_time']}</td>
                </tr>";
            }
        } else {
            echo "<tr><td colspan='7'>No timetable available for your class.</td></tr>";
        }
        ?>
    </table>

    <!-- Another Back Button at Bottom (Optional) -->
    <div style="text-align: center; margin-top: 20px;">
        <a href="student_dashboard.php" class="back-btn">← Back to Dashboard</a>
    </div>

</div>

</body>
</html>
