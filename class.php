<?php
include 'conn.php';
include 'navbar.php';

// Handle Add Class
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['add_class'])) {
    $class_name = $_POST['class_name'];

    $sql = "INSERT INTO class (class_name) VALUES ('$class_name')";
    if (mysqli_query($conn, $sql)) {
        echo "<script>alert('Class added successfully!'); window.location='class.php';</script>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}

// Fetch all classes
$classes = mysqli_query($conn, "SELECT * FROM class ORDER BY class_id ASC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Class Management</title>
<style>
    body {
        font-family: "Poppins", sans-serif;
        margin: 0;
        background: #f0f2f5;
    }
    .container {
        max-width: 700px;
        margin: 100px auto;
        padding: 30px;
        background: #fff;
        border-radius: 15px;
        box-shadow: 0 8px 25px rgba(0,0,0,0.1);
        animation: fadeIn 0.5s ease-in-out;
    }
    @keyframes fadeIn { from {opacity:0; transform:translateY(20px);} to {opacity:1; transform:translateY(0);} }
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
    input {
        width: 100%;
        padding: 10px;
        margin-bottom: 16px;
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
    <h2>Class Management</h2>
    <button class="add-btn" onclick="openModal()">Add Class</button>
    <table>
        <tr>
            <th>ID</th>
            <th>Class Name</th>
        </tr>
        <?php while($row = mysqli_fetch_assoc($classes)) { ?>
        <tr>
            <td><?= $row['class_id'] ?></td>
            <td><?= $row['class_name'] ?></td>
        </tr>
        <?php } ?>
    </table>
</div>

<!-- Modal Form -->
<div class="modal" id="addModal">
    <div class="modal-content">
        <span class="close-btn" onclick="closeModal()">&times;</span>
        <h2>Add Class</h2>
        <form method="POST" action="">
            <label>Class Name:</label>
            <input type="text" name="class_name" placeholder="Enter Class Name" required>
            <button type="submit" name="add_class" class="submit-btn">Save Class</button>
        </form>
    </div>
</div>

</body>
</html>