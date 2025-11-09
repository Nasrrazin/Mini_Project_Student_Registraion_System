<?php
include 'conn.php';

if (isset($_GET['faculty_id'])) {
    $faculty_id = $_GET['faculty_id'];

    $result = mysqli_query($conn, "SELECT * FROM course WHERE faculty_id='$faculty_id'");
    $courses = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $courses[] = $row;
    }
    echo json_encode($courses);
} else {
    echo json_encode([]); // return empty if nothing passed
}
?>
