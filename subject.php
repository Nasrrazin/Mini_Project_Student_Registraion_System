<?php
include 'conn.php';
include 'navbar.php';

// Handle Add Subject
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['add_subject'])) {
    $subject_name = $_POST['subject_name'];
    $course_id = $_POST['course_id'];
    $lecturer_id = $_POST['lecturer_id'];

    $sql = "INSERT INTO subject (subject_name, course_id, lecturer_id) VALUES ('$subject_name', '$course_id', '$lecturer_id')";
    if (mysqli_query($conn, $sql)) {
        echo "<script>alert('Subject added successfully!'); window.location='subject.php';</script>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}

// Fetch all subjects
$subjects = mysqli_query($conn, "SELECT s.subject_id, s.subject_name, c.course_name, l.lecturer_name
                                FROM subject s
                                LEFT JOIN course c ON s.course_id = c.course_id
                                LEFT JOIN lecturer l ON s.lecturer_id = l.lect_id
                                ORDER BY s.subject_id ASC");

?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Subjects Management</title>
<style>
    body {
        font-family: "Poppins", sans-serif;
        margin: 0;
        padding: 0;
        background: #f0f2f5;
    }
    .container {
        max-width: 900px;
        margin: 100px auto;
        padding: 30px;
        background: #fff;
        border-radius: 15px;
        box-shadow: 0 8px 25px rgba(0,0,0,0.1);
        animation: fadeIn 0.5s ease-in-out;
    }
    @keyframes fadeIn { from { opacity:0; transform:translateY(20px);} to { opacity:1; transform:translateY(0);} }
    h2 {
        color: #2575fc;
        margin-bottom: 20px;
        text-align: center;
    }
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
        background: #2575fc;
        color: #fff;
    }
    .add-btn {
        display: block;
        margin: 0 auto 20px auto;
        padding: 12px 20px;
        background: #2575fc;
        color: #fff;
        border: none;
        border-radius: 8px;
        cursor: pointer;
        transition: 0.3s;
    }
    .add-btn:hover { background: #6a11cb; }

    /* Modal */
    .modal {
        display: none;
        position: fixed;
        top: 0; left: 0;
        width: 100%; height: 100%;
        background: rgba(0,0,0,0.5);
        justify-content: center;
        align-items: center;
        z-index: 100;
    }
    .modal-content {
        background: #fff;
        padding: 30px;
        border-radius: 15px;
        width: 400px;
        position: relative;
    }
    .close-btn {
        position: absolute;
        top: 10px; right: 15px;
        font-size: 22px;
        cursor: pointer;
        color: #555;
    }
    input, select {
        width: 100%;
        padding: 10px;
        margin: 8px 0 16px;
        border: 1px solid #ccc;
        border-radius: 8px;
        font-size: 15px;
    }
    button.submit-btn {
        width: 100%;
        padding: 12px;
        background: #2575fc;
        color: #fff;
        border: none;
        border-radius: 8px;
        cursor: pointer;
        font-weight: bold;
    }
    button.submit-btn:hover { background: #6a11cb; }
</style>
<script>
function openModal() { document.getElementById('addModal').style.display = 'flex'; }
function closeModal() { document.getElementById('addModal').style.display = 'none'; }
</script>
</head>
<body>

<div class="container">
    <h2>Subjects Management</h2>
    <button class="add-btn" onclick="openModal()">Add Subject</button>
    <table>
        <tr>
            <th>ID</th>
            <th>Subject Name</th>
            <th>Course</th>
            <th>Lecturer</th>
        </tr>
        <?php while($row = mysqli_fetch_assoc($subjects)) { ?>
        <tr>
            <td><?= $row['subject_id'] ?></td>
            <td><?= $row['subject_name'] ?></td>
            <td><?= $row['course_name'] ?? '-' ?></td>
            <td><?= $row['lecturer_name'] ?? '-' ?></td>
        </tr>
        <?php } ?>
    </table>
</div>

<!-- Modal Form -->
<div class="modal" id="addModal">
    <div class="modal-content">
        <span class="close-btn" onclick="closeModal()">&times;</span>
        <h2>Add Subject</h2>
        <form method="POST" action="">
            <label>Subject Name:</label>
            <input type="text" name="subject_name" required>

            <label>Course:</label>
            <select name="course_id">
                <option value="">-- Select Course --</option>
                <?php
                $courses = mysqli_query($conn, "SELECT course_id, course_name FROM course");
                while($c = mysqli_fetch_assoc($courses)) {
                    echo "<option value='{$c['course_id']}'>{$c['course_name']}</option>";
                }
                ?>
            </select>

            <label>Lecturer:</label>
            <select name="lecturer_id">
                <option value="">-- Select Lecturer --</option>
                <?php
$lecturers = mysqli_query($conn, "SELECT lect_id, lecturer_name FROM lecturer");
while($l = mysqli_fetch_assoc($lecturers)) {
    echo "<option value='{$l['lect_id']}'>{$l['lecturer_name']}</option>";
}
?>
            </select>

            <button type="submit" name="add_subject" class="submit-btn">Save Subject</button>
        </form>
    </div>
</div>

</body>
</html>
