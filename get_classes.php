<?php
include 'conn.php';

if (isset($_GET['course_id'])) {
    $course_id = $_GET['course_id'];

    // Fetch all classes linked to this course
    $result = mysqli_query($conn, "SELECT * FROM class WHERE course_id='$course_id'");
    $classes = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $classes[] = $row;
    }

    echo json_encode($classes);
} else {
    echo json_encode([]); // if no course_id sent, return empty array
}
?>
