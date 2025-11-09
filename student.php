<?php
include 'conn.php';
include 'navbar.php';

// Handle Add Student
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['add_student'])) {
    $student_name = $_POST['student_name'];
    $email = $_POST['email'];
    $gender = $_POST['gender'];
    $age = $_POST['age'];
    $course_id = $_POST['course_id'];
    $faculty_id = $_POST['faculty_id'];
    $class = $_POST['class'];

    // Fetch course code for matric prefix
    $course_result = mysqli_query($conn, "SELECT course_code FROM course WHERE course_id='$course_id'");
    $course_row = mysqli_fetch_assoc($course_result);
    $course_prefix = strtoupper($course_row['course_code']);
    $year = date("Y");

    // Generate matric number
    $query = "SELECT matric_number FROM student WHERE matric_number LIKE '$course_prefix$year%' ORDER BY matric_number DESC LIMIT 1";
    $result = mysqli_query($conn, $query);

    if (mysqli_num_rows($result) > 0) {
        $last_matric = mysqli_fetch_assoc($result)['matric_number'];
        $number = substr($last_matric, -3) + 1;
    } else {
        $number = 1;
    }
    $new_matric = $course_prefix . $year . str_pad($number, 3, '0', STR_PAD_LEFT);

    // Auto password
    $first_two = strtoupper(substr($student_name, 0, 2));
    $auto_password = $first_two . '@' . $new_matric;
    $hashed_password = password_hash($auto_password, PASSWORD_DEFAULT);

    // Insert into DB
    $sql = "INSERT INTO student (student_name, email, gender, age, matric_number, course_id, faculty_id, class, password) 
            VALUES ('$student_name', '$email', '$gender', '$age', '$new_matric', '$course_id', '$faculty_id', '$class', '$hashed_password')";
    if (mysqli_query($conn, $sql)) {
        echo "<script>alert('Student added!\\nMatric: $new_matric\\nPassword: $auto_password'); window.location='student.php';</script>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}

// Fetch all students
$students = mysqli_query($conn, "SELECT s.student_id, s.student_name, s.email, s.gender, s.age, s.matric_number, s.class, 
                                        f.faculty_name, c.course_name
                                FROM student s
                                LEFT JOIN faculty f ON s.faculty_id=f.faculty_id
                                LEFT JOIN course c ON s.course_id=c.course_id
                                ORDER BY s.student_id ASC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Student Management</title>
<style>
body {
    font-family: "Poppins", sans-serif;
    background: #f0f2f5;
    margin: 0;
    padding: 0;
}
.container {
    max-width: 1100px;
    margin: 100px auto;
    padding: 30px;
    background: #fff;
    border-radius: 15px;
    box-shadow: 0 8px 25px rgba(0,0,0,0.1);
    animation: fadeIn 0.5s ease-in-out;
}
@keyframes fadeIn { from { opacity:0; transform:translateY(20px);} to { opacity:1; transform:translateY(0);} }
h2 { color: #2575fc; text-align: center; margin-bottom: 20px; }
table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
th, td { text-align: center; padding: 12px; border-bottom: 1px solid #ddd; }
th { background: #2575fc; color: #fff; }
.add-btn { display: block; margin: 0 auto 20px auto; padding: 12px 20px; background: #2575fc; color: #fff; border: none; border-radius: 8px; cursor: pointer; transition: 0.3s; }
.add-btn:hover { background: #6a11cb; }

.modal { display: none; position: fixed; top:0; left:0; width:100%; height:100%; background: rgba(0,0,0,0.5); justify-content:center; align-items:center; z-index:100; }
.modal-content { background: #fff; padding: 30px; border-radius: 15px; width: 500px; position: relative; }
.close-btn { position: absolute; top: 10px; right: 15px; font-size: 22px; cursor: pointer; color: #555; }
input, select { width: 100%; padding: 10px; margin-bottom: 16px; border: 1px solid #ccc; border-radius: 8px; font-size: 15px; }
button.submit-btn { width: 100%; padding: 12px; background: #2575fc; color: #fff; border: none; border-radius: 8px; cursor: pointer; font-weight: bold; }
button.submit-btn:hover { background: #6a11cb; }
</style>
<script>
function openModal() { document.getElementById('addModal').style.display = 'flex'; }
function closeModal() { document.getElementById('addModal').style.display = 'none'; }
</script>
</head>
<body>

<div class="container">
    <h2>Student Management</h2>
    <button class="add-btn" onclick="openModal()">Add Student</button>
    <table>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Gender</th>
            <th>Age</th>
            <th>Matric No</th>
            <th>Faculty</th>
            <th>Course</th>
            <th>Class</th>
        </tr>
        <?php while($row = mysqli_fetch_assoc($students)) { ?>
        <tr>
            <td><?= $row['student_id'] ?></td>
            <td><?= htmlspecialchars($row['student_name']) ?></td>
            <td><?= htmlspecialchars($row['email']) ?></td>
            <td><?= $row['gender'] ?></td>
            <td><?= $row['age'] ?></td>
            <td><?= $row['matric_number'] ?></td>
            <td><?= $row['faculty_name'] ?? '-' ?></td>
            <td><?= $row['course_name'] ?? '-' ?></td>
            <td><?= $row['class'] ?></td>
        </tr>
        <?php } ?>
    </table>
</div>

<!-- Modal Form -->
<div class="modal" id="addModal">
    <div class="modal-content">
        <span class="close-btn" onclick="closeModal()">&times;</span>
        <h2>Add Student</h2>
        <form method="POST" action="">
            <label>Student Name:</label>
            <input type="text" name="student_name" required>

            <label>Email:</label>
            <input type="email" name="email" required>

            <label>Gender:</label>
            <select name="gender" required>
                <option value="">-- Select Gender --</option>
                <option value="Male">Male</option>
                <option value="Female">Female</option>
            </select>

            <label>Age:</label>
            <input type="number" name="age" min="15" max="60" required>

            <label>Faculty:</label>
            <select name="faculty_id" required>
                <option value="">-- Select Faculty --</option>
                <?php
                $faculties = mysqli_query($conn, "SELECT faculty_id, faculty_name FROM faculty");
                while($f = mysqli_fetch_assoc($faculties)) {
                    echo "<option value='{$f['faculty_id']}'>{$f['faculty_name']}</option>";
                }
                ?>
            </select>

            <label>Course:</label>
            <select name="course_id" required>
                <option value="">-- Select Course --</option>
                <?php
                $courses = mysqli_query($conn, "SELECT course_id, course_name FROM course");
                while($c = mysqli_fetch_assoc($courses)) {
                    echo "<option value='{$c['course_id']}'>{$c['course_name']}</option>";
                }
                ?>
            </select>

            <label>Class:</label>
            <select name="class" required>
                <option value="">-- Select Class --</option>
                <?php
                $classes = mysqli_query($conn, "SELECT class_name FROM class ORDER BY class_name ASC");
                while($cls = mysqli_fetch_assoc($classes)) {
                    echo "<option value='{$cls['class_name']}'>{$cls['class_name']}</option>";
                }
                ?>
            </select>

            <button type="submit" name="add_student" class="submit-btn">Save Student</button>
        </form>
    </div>
</div>

</body>
</html>
