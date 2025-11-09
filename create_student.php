<?php
include 'conn.php';

// Generate matric number automatically
function generateMatricNumber($conn) {
    $year = date("Y");
    $query = "SELECT matric_no FROM student ORDER BY student_id DESC LIMIT 1";
    $result = mysqli_query($conn, $query);
    if (mysqli_num_rows($result) > 0) {
        $last = mysqli_fetch_assoc($result)['matric_no'];
        $num = substr($last, -4) + 1;
    } else {
        $num = 1;
    }
    return $year . str_pad($num, 4, '0', STR_PAD_LEFT);
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['student_name'];
    $class_id = $_POST['class_id'];
    $matric_no = $_POST['matric_no'];
    $password = "Is@" . $matric_no;

    // Check if class quota reached
    $check = mysqli_query($conn, "SELECT quota, current_students FROM class WHERE class_id='$class_id'");
    $classData = mysqli_fetch_assoc($check);
    if ($classData['current_students'] >= $classData['quota']) {
        echo "<script>alert('Class is full! Choose another class.');</script>";
    } else {
        // Insert student
        $sql = "INSERT INTO student (matric_no, student_name, password, class_id) 
                VALUES ('$matric_no', '$name', '$password', '$class_id')";
        if (mysqli_query($conn, $sql)) {
            // Update class count
            mysqli_query($conn, "UPDATE class SET current_students = current_students + 1 WHERE class_id='$class_id'");
            echo "<script>alert('Student created successfully!');</script>";
        } else {
            echo "Error: " . mysqli_error($conn);
        }
    }
}

// Fetch all faculties
$faculties = mysqli_query($conn, "SELECT * FROM faculty");
$matric_no = generateMatricNumber($conn);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Create Student</title>
    <script>
        async function fetchCourses() {
    const facultyId = document.getElementById("faculty").value;

    if (!facultyId) {
        document.getElementById("course").innerHTML = "<option value=''>-- Select Course --</option>";
        return;
    }

    const response = await fetch("get_courses.php?faculty_id=" + facultyId);
    const courses = await response.json();

    const courseSelect = document.getElementById("course");
    courseSelect.innerHTML = "<option value=''>-- Select Course --</option>";
    courses.forEach(c => {
        const opt = document.createElement("option");
        opt.value = c.course_id;
        opt.textContent = c.course_name;
        courseSelect.appendChild(opt);
    });

    document.getElementById("class").innerHTML = "<option value=''>-- Select Class --</option>";
}
        async function fetchClasses() {
            const courseId = document.getElementById("course").value;
            const response = await fetch("get_classes.php?course_id=" + courseId);
            const classes = await response.json();

            const classSelect = document.getElementById("class");
            classSelect.innerHTML = "<option value=''>-- Select Class --</option>";
            classes.forEach(c => {
                const opt = document.createElement("option");
                opt.value = c.class_id;
                opt.textContent = c.class_name + ' (Available: ' + (c.quota - c.current_students) + ')';
                classSelect.appendChild(opt);
            });
        }

        function updatePasswordPreview() {
            const name = document.getElementById("student_name").value.trim();
            const matric = document.getElementById("matric_no").value.trim();
            if (name && matric) {
                document.getElementById("password_preview").value = name.substring(0, 2) + "@" + matric;
            } else {
                document.getElementById("password_preview").value = "";
            }
        }
    </script>
</head>
<body>
<h2>Create Student (Admin)</h2>
<form method="POST" action="">
    <label>Faculty:</label>
    <select id="faculty" name="faculty_id" onchange="fetchCourses()" required>
        <option value="">-- Select Faculty --</option>
        <?php while ($row = mysqli_fetch_assoc($faculties)) { ?>
            <option value="<?= $row['faculty_id'] ?>"><?= $row['faculty_name'] ?></option>
        <?php } ?>
    </select>
    <br><br>

    <label>Course:</label>
    <select id="course" name="course_id" onchange="fetchClasses()" required>
        <option value="">-- Select Course --</option>
    </select>
    <br><br>

    <label>Class:</label>
    <select id="class" name="class_id" required>
        <option value="">-- Select Class --</option>
    </select>
    <br><br>

    <label>Student Name:</label>
    <input type="text" name="student_name" id="student_name" onkeyup="updatePasswordPreview()" required>
    <br><br>

    <label>Matric No:</label>
    <input type="text" name="matric_no" id="matric_no" value="<?= $matric_no ?>" readonly>
    <br><br>

    <label>Default Password:</label>
    <input type="text" id="password_preview" readonly>
    <br><br>

    <button type="submit">Create Student</button>
</form>
</body>
</html>