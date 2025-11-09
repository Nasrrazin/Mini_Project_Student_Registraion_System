<?php
include 'conn.php';
session_start();

// Redirect if not logged in
if (!isset($_SESSION['student_id'])) {
    header("Location: login.php");
    exit();
}

// Get logged-in student information
$student_id = $_SESSION['student_id'];
$student_query = "SELECT student_name FROM student WHERE student_id = '$student_id'";
$student_result = mysqli_query($conn, $student_query);
$student = mysqli_fetch_assoc($student_result);
$student_name = $student['student_name'] ?? 'Student';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Student Dashboard</title>
    <style>
        body {
            background: #eef2ff;
            font-family: 'Poppins', sans-serif;
            margin: 0;
            padding: 0;
        }

        /* ===== NAVBAR ===== */
        nav {
            background: #1e3a8a;
            padding: 15px 40px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        }

        nav .logo {
            color: #fff;
            font-weight: 600;
            font-size: 20px;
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

        /* ===== DASHBOARD ===== */
        .dashboard {
            text-align: center;
            margin-top: 60px;
        }

        .dashboard h1 {
            color: #1e3a8a;
        }

        .dashboard p {
            color: #475569;
        }

        .card {
            background: white;
            border-radius: 15px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
            padding: 30px;
            margin: 30px auto;
            width: 350px;
        }

        .card h3 {
            color: #334155;
        }

        .card a, .card button {
            text-decoration: none;
            background: #2563eb;
            color: white;
            padding: 10px 20px;
            border-radius: 8px;
            display: inline-block;
            margin-top: 15px;
            border: none;
            cursor: pointer;
            transition: background 0.3s;
        }

        .card a:hover, .card button:hover {
            background: #1d4ed8;
        }

        form {
            text-align: left;
            margin-top: 15px;
        }

        label {
            display: block;
            margin-bottom: 5px;
            color: #334155;
            font-weight: 500;
        }

        input {
            width: 100%;
            padding: 8px;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            margin-bottom: 10px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }

        th, td {
            padding: 10px;
            border-bottom: 1px solid #e2e8f0;
            text-align: center;
        }

        th {
            background-color: #f1f5f9;
            color: #334155;
        }

        .cgpa-box {
            margin-top: 15px;
            padding: 10px;
            background: #dbeafe;
            border-radius: 10px;
            font-weight: 600;
            color: #1e3a8a;
        }
    </style>
</head>
<body>

    <!-- Student Navbar -->
    <nav>
        <div class="logo">Student Portal</div>

        <div class="nav-right">
            <a href="student_timetable.php">Timetable</a>
            <a href="logout.php" class="logout">Logout</a>
        </div>
    </nav>

    <div class="dashboard">
        <h1>Welcome, <?php echo htmlspecialchars($student_name); ?> 🎓</h1>
        <p>You can view your timetable and GPA below.</p>

        <!-- Timetable Card -->
        <div class="card">
            <h3>View Your Timetable</h3>
            <a href="student_timetable.php">Open Timetable</a>
        </div>

        <!-- GPA Card -->
        <div class="card">
            <h3>Your GPA & CGPA</h3>

            <?php
            if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['add_gpa'])) {
                $semester = $_POST['semester'];
                $gpa = $_POST['gpa'];

                if ($gpa >= 0.1 && $gpa <= 4.0) {
                    $sql = "INSERT INTO gpa (student_id, semester, gpa) VALUES ('$student_id', '$semester', '$gpa')";
                    if (mysqli_query($conn, $sql)) {
                        echo "<script>alert('GPA added successfully!'); window.location='student_dashboard.php';</script>";
                    } else {
                        echo "<p style='color:red;'>Error adding GPA.</p>";
                    }
                } else {
                    echo "<p style='color:red;'>GPA must be between 0.1 and 4.0</p>";
                }
            }
            ?>

            <form method="POST" action="">
                <label for="semester">Semester</label>
                <input type="text" name="semester" placeholder="e.g., Semester 1 2025" required>

                <label for="gpa">GPA (0.1 - 4.0)</label>
                <input type="number" step="0.01" min="0.1" max="4.0" name="gpa" required>

                <button type="submit" name="add_gpa">Add GPA</button>
            </form>

            <table>
                <thead>
                    <tr>
                        <th>Semester</th>
                        <th>GPA</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $query = "SELECT semester, gpa FROM gpa WHERE student_id = '$student_id' ORDER BY gpa_id ASC";
                    $result = mysqli_query($conn, $query);

                    $total_gpa = 0;
                    $count = 0;

                    if (mysqli_num_rows($result) > 0) {
                        while ($row = mysqli_fetch_assoc($result)) {
                            echo "<tr>
                                    <td>{$row['semester']}</td>
                                    <td>{$row['gpa']}</td>
                                  </tr>";
                            $total_gpa += $row['gpa'];
                            $count++;
                        }
                    } else {
                        echo "<tr><td colspan='2'>No GPA records yet.</td></tr>";
                    }
                    ?>
                </tbody>
            </table>

            <?php
            if ($count > 0) {
                $cgpa = $total_gpa / $count;
                echo "<div class='cgpa-box'>Cumulative GPA (CGPA): " . number_format($cgpa, 2) . "</div>";
            }
            ?>
        </div>
    </div>

</body>
</html>
