<?php
include 'conn.php';
include 'navbar.php';

// ADD TIMETABLE
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['add_timetable'])) {
    $day_id = $_POST['day_id'];
    $course_id = $_POST['course_id'];
    $lecturer_id = $_POST['lecturer_id'];
    $subject_id = $_POST['subject_id'];
    $class_id = $_POST['class_id'];
    $start_time = $_POST['start_time'];
    $end_time = $_POST['end_time'];

    $sql = "INSERT INTO timetable (day_id, course_id, lecturer_id, subject_id, class_id, start_time, end_time)
            VALUES ('$day_id', '$course_id', '$lecturer_id', '$subject_id', '$class_id', '$start_time', '$end_time')";
    if (mysqli_query($conn, $sql)) {
        echo "<script>alert('Timetable entry added successfully!'); window.location='timetable.php';</script>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}

// EDIT TIMETABLE
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['edit_timetable'])) {
    $timetable_id = $_POST['timetable_id'];
    $day_id = $_POST['day_id'];
    $course_id = $_POST['course_id'];
    $lecturer_id = $_POST['lecturer_id'];
    $subject_id = $_POST['subject_id'];
    $class_id = $_POST['class_id'];
    $start_time = $_POST['start_time'];
    $end_time = $_POST['end_time'];

    $sql = "UPDATE timetable 
            SET day_id='$day_id', course_id='$course_id', lecturer_id='$lecturer_id', subject_id='$subject_id', 
                class_id='$class_id', start_time='$start_time', end_time='$end_time'
            WHERE timetable_id='$timetable_id'";
    if (mysqli_query($conn, $sql)) {
        echo "<script>alert('Timetable updated successfully!'); window.location='timetable.php';</script>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}

// DELETE TIMETABLE
if (isset($_GET['delete_id'])) {
    $id = $_GET['delete_id'];
    mysqli_query($conn, "DELETE FROM timetable WHERE timetable_id='$id'");
    echo "<script>alert('Timetable entry deleted successfully!'); window.location='timetable.php';</script>";
}

// FETCH TIMETABLE DATA
$timetables = mysqli_query($conn, "
    SELECT t.timetable_id, d.day_name, c.course_name, l.lecturer_name, s.subject_name, cl.class_name, 
           t.start_time, t.end_time, t.day_id, t.course_id, t.lecturer_id, t.subject_id, t.class_id
    FROM timetable t
    LEFT JOIN days d ON t.day_id = d.day_id
    LEFT JOIN course c ON t.course_id = c.course_id
    LEFT JOIN lecturer l ON t.lecturer_id = l.lect_id
    LEFT JOIN subject s ON t.subject_id = s.subject_id
    LEFT JOIN class cl ON t.class_id = cl.class_id
    ORDER BY t.timetable_id ASC
");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Timetable Management</title>
<style>
body {
    font-family: "Poppins", sans-serif;
    margin: 0;
    padding: 0;
    background: #f0f2f5;
}
.container {
    max-width: 1100px;
    margin: 100px auto;
    background: #fff;
    padding: 30px;
    border-radius: 15px;
    box-shadow: 0 8px 25px rgba(0,0,0,0.1);
}
h2 {
    color: #2563eb;
    text-align: center;
    margin-bottom: 20px;
}
table {
    width: 100%;
    border-collapse: collapse;
}
th, td {
    text-align: center;
    padding: 12px;
    border-bottom: 1px solid #ddd;
}
th {
    background: #2563eb;
    color: white;
}
.btn {
    padding: 6px 10px;
    border-radius: 6px;
    text-decoration: none;
    font-weight: 500;
    margin: 0 3px;
}
.add-btn {
    background: #2563eb;
    color: white;
    border: none;
    padding: 12px 20px;
    border-radius: 8px;
    cursor: pointer;
    display: block;
    margin: 0 auto 20px auto;
}
.edit-btn {
    background: #facc15;
    color: black;
}
.delete-btn {
    background: #ef4444;
    color: white;
}
.add-btn:hover { background: #1d4ed8; }
.edit-btn:hover { background: #eab308; }
.delete-btn:hover { background: #dc2626; }

/* Modal */
.modal {
    display: none;
    position: fixed;
    top:0; left:0;
    width:100%; height:100%;
    background: rgba(0,0,0,0.5);
    justify-content:center;
    align-items:center;
}
.modal-content {
    background: white;
    padding: 25px;
    border-radius: 15px;
    width: 480px;
    position: relative;
}
.close-btn {
    position: absolute;
    top: 10px;
    right: 15px;
    cursor: pointer;
    font-size: 22px;
}
input, select {
    width: 100%;
    padding: 8px;
    margin-bottom: 10px;
    border-radius: 6px;
    border: 1px solid #ccc;
}
.submit-btn {
    background: #2563eb;
    color: white;
    padding: 10px 20px;
    border: none;
    border-radius: 6px;
    cursor: pointer;
    font-weight: bold;
}
.submit-btn:hover { background: #1d4ed8; }
</style>

<script>
function openModal(id) {
    document.getElementById(id).style.display = 'flex';
}
function closeModal(id) {
    document.getElementById(id).style.display = 'none';
}
</script>
</head>
<body>

<div class="container">
    <h2>Timetable Management</h2>
    <button class="add-btn" onclick="openModal('addModal')">Add Timetable Entry</button>

    <table>
        <tr>
            <th>ID</th>
            <th>Day</th>
            <th>Course</th>
            <th>Lecturer</th>
            <th>Subject</th>
            <th>Class</th>
            <th>Start Time</th>
            <th>End Time</th>
            <th>Action</th>
        </tr>
        <?php while($row = mysqli_fetch_assoc($timetables)) { ?>
        <tr>
            <td><?= $row['timetable_id'] ?></td>
            <td><?= $row['day_name'] ?></td>
            <td><?= $row['course_name'] ?></td>
            <td><?= $row['lecturer_name'] ?></td>
            <td><?= $row['subject_name'] ?></td>
            <td><?= $row['class_name'] ?></td>
            <td><?= $row['start_time'] ?></td>
            <td><?= $row['end_time'] ?></td>
            <td>
                <a class="btn edit-btn" onclick="openModal('editModal<?= $row['timetable_id'] ?>')">Edit</a>
                <a class="btn delete-btn" href="?delete_id=<?= $row['timetable_id'] ?>" onclick="return confirm('Are you sure you want to delete this entry?')">Delete</a>
            </td>
        </tr>

        <!-- Edit Modal -->
        <div class="modal" id="editModal<?= $row['timetable_id'] ?>">
            <div class="modal-content">
                <span class="close-btn" onclick="closeModal('editModal<?= $row['timetable_id'] ?>')">&times;</span>
                <h2>Edit Timetable</h2>
                <form method="POST" action="">
                    <input type="hidden" name="timetable_id" value="<?= $row['timetable_id'] ?>">
                    
                    <label>Day:</label>
                    <select name="day_id" required>
                        <?php
                        $days = mysqli_query($conn, "SELECT * FROM days");
                        while($d = mysqli_fetch_assoc($days)) {
                            $sel = $row['day_id'] == $d['day_id'] ? 'selected' : '';
                            echo "<option value='{$d['day_id']}' $sel>{$d['day_name']}</option>";
                        }
                        ?>
                    </select>

                    <label>Course:</label>
                    <select name="course_id" required>
                        <?php
                        $courses = mysqli_query($conn, "SELECT * FROM course");
                        while($c = mysqli_fetch_assoc($courses)) {
                            $sel = $row['course_id'] == $c['course_id'] ? 'selected' : '';
                            echo "<option value='{$c['course_id']}' $sel>{$c['course_name']}</option>";
                        }
                        ?>
                    </select>

                    <label>Lecturer:</label>
                    <select name="lecturer_id" required>
                        <?php
                        $lects = mysqli_query($conn, "SELECT * FROM lecturer");
                        while($l = mysqli_fetch_assoc($lects)) {
                            $sel = $row['lecturer_id'] == $l['lect_id'] ? 'selected' : '';
                            echo "<option value='{$l['lect_id']}' $sel>{$l['lecturer_name']}</option>";
                        }
                        ?>
                    </select>

                    <label>Subject:</label>
                    <select name="subject_id" required>
                        <?php
                        $subs = mysqli_query($conn, "SELECT * FROM subject");
                        while($s = mysqli_fetch_assoc($subs)) {
                            $sel = $row['subject_id'] == $s['subject_id'] ? 'selected' : '';
                            echo "<option value='{$s['subject_id']}' $sel>{$s['subject_name']}</option>";
                        }
                        ?>
                    </select>

                    <label>Class:</label>
                    <select name="class_id" required>
                        <?php
                        $cls = mysqli_query($conn, "SELECT * FROM class");
                        while($cl = mysqli_fetch_assoc($cls)) {
                            $sel = $row['class_id'] == $cl['class_id'] ? 'selected' : '';
                            echo "<option value='{$cl['class_id']}' $sel>{$cl['class_name']}</option>";
                        }
                        ?>
                    </select>

                    <label>Start Time:</label>
                    <input type="time" name="start_time" value="<?= $row['start_time'] ?>" required>

                    <label>End Time:</label>
                    <input type="time" name="end_time" value="<?= $row['end_time'] ?>" required>

                    <button type="submit" name="edit_timetable" class="submit-btn">Update</button>
                </form>
            </div>
        </div>
        <?php } ?>
    </table>
</div>

<!-- Add Modal -->
<div class="modal" id="addModal">
    <div class="modal-content">
        <span class="close-btn" onclick="closeModal('addModal')">&times;</span>
        <h2>Add Timetable</h2>
        <form method="POST" action="">
            <label>Day:</label>
            <select name="day_id" required>
                <option value="">-- Select Day --</option>
                <?php
                $days = mysqli_query($conn, "SELECT * FROM days");
                while($d = mysqli_fetch_assoc($days)) {
                    echo "<option value='{$d['day_id']}'>{$d['day_name']}</option>";
                }
                ?>
            </select>

            <label>Course:</label>
            <select name="course_id" required>
                <option value="">-- Select Course --</option>
                <?php
                $courses = mysqli_query($conn, "SELECT * FROM course");
                while($c = mysqli_fetch_assoc($courses)) {
                    echo "<option value='{$c['course_id']}'>{$c['course_name']}</option>";
                }
                ?>
            </select>

            <label>Lecturer:</label>
            <select name="lecturer_id" required>
                <option value="">-- Select Lecturer --</option>
                <?php
                $lects = mysqli_query($conn, "SELECT * FROM lecturer");
                while($l = mysqli_fetch_assoc($lects)) {
                    echo "<option value='{$l['lect_id']}'>{$l['lecturer_name']}</option>";
                }
                ?>
            </select>

            <label>Subject:</label>
            <select name="subject_id" required>
                <option value="">-- Select Subject --</option>
                <?php
                $subs = mysqli_query($conn, "SELECT * FROM subject");
                while($s = mysqli_fetch_assoc($subs)) {
                    echo "<option value='{$s['subject_id']}'>{$s['subject_name']}</option>";
                }
                ?>
            </select>

            <label>Class:</label>
            <select name="class_id" required>
                <option value="">-- Select Class --</option>
                <?php
                $cls = mysqli_query($conn, "SELECT * FROM class");
                while($cl = mysqli_fetch_assoc($cls)) {
                    echo "<option value='{$cl['class_id']}'>{$cl['class_name']}</option>";
                }
                ?>
            </select>

            <label>Start Time:</label>
            <input type="time" name="start_time" required>

            <label>End Time:</label>
            <input type="time" name="end_time" required>

            <button type="submit" name="add_timetable" class="submit-btn">Save</button>
        </form>
    </div>
</div>

</body>
</html>
