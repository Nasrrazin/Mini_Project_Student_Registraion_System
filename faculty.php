<?php
include 'conn.php';
include 'navbar.php';

// Handle Add Faculty
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['add_faculty'])) {
    $faculty_name = $_POST['faculty_name'];
    $faculty_code = $_POST['faculty_code'];

    $sql = "INSERT INTO faculty (faculty_name, faculty_code) VALUES ('$faculty_name', '$faculty_code')";
    if (mysqli_query($conn, $sql)) {
        echo "<script>alert('Faculty added successfully!'); window.location='faculty.php';</script>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}

// Fetch all faculties
$faculties = mysqli_query($conn, "SELECT * FROM faculty ORDER BY faculty_id ASC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Faculty Management</title>
<style>
body {
    font-family: "Poppins", sans-serif;
    background: #f0f2f5;
    margin: 0;
    padding: 0;
}
/* --- NAVBAR --- */
.navbar {
    width: 100%;
    background: #0d1117;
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
.navbar .title {
    font-size: 20px;
    font-weight: 600;
    color: #00bcd4;
}
.navbar a {
    color: #fff;
    text-decoration: none;
    margin: 0 10px;
    font-weight: 500;
    transition: color 0.3s ease;
}
.navbar a:hover { color: #00bcd4; }
.navbar .logout { background: #e63946; padding: 8px 15px; border-radius: 6px; color: #fff; text-decoration: none; transition: 0.3s; }
.navbar .logout:hover { background: #ff4d5a; }

/* --- CONTAINER --- */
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
h2 { color: #2575fc; text-align: center; margin-bottom: 20px; }

/* --- TABLE --- */
table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
th, td { text-align: center; padding: 12px; border-bottom: 1px solid #ddd; }
th { background: #2575fc; color: #fff; }
.add-btn { display: block; margin: 0 auto 20px auto; padding: 12px 20px; background: #2575fc; color: #fff; border: none; border-radius: 8px; cursor: pointer; transition: 0.3s; }
.add-btn:hover { background: #6a11cb; }

/* --- MODAL --- */
.modal { display: none; position: fixed; top:0; left:0; width:100%; height:100%; background: rgba(0,0,0,0.5); justify-content:center; align-items:center; z-index:100; }
.modal-content { background: #fff; padding: 30px; border-radius: 15px; width: 500px; position: relative; }
.close-btn { position: absolute; top: 10px; right: 15px; font-size: 22px; cursor: pointer; color: #555; }
input { width: 100%; padding: 10px; margin-bottom: 16px; border: 1px solid #ccc; border-radius: 8px; font-size: 15px; }
button.submit-btn { width: 100%; padding: 12px; background: #2575fc; color: #fff; border: none; border-radius: 8px; cursor: pointer; font-weight: bold; }
button.submit-btn:hover { background: #6a11cb; }
</style>
<script>
function openModal() { document.getElementById('addModal').style.display = 'flex'; }
function closeModal() { document.getElementById('addModal').style.display = 'none'; }
function generateFacultyCode() {
    const input = document.getElementById("faculty_name");
    const codeInput = document.getElementById("faculty_code");
    const value = input.value.trim().toUpperCase().replace(/\s+/g, '');
    if(value) codeInput.value = value.substring(0,3) + new Date().getFullYear() + "001";
    else codeInput.value = "";
}
</script>
</head>
<body>

<div class="container">
    <h2>Faculty Management</h2>
    <button class="add-btn" onclick="openModal()">Add Faculty</button>
    <table>
        <tr>
            <th>ID</th>
            <th>Faculty Name</th>
            <th>Faculty Code</th>
        </tr>
        <?php while($row = mysqli_fetch_assoc($faculties)) { ?>
        <tr>
            <td><?= $row['faculty_id'] ?></td>
            <td><?= htmlspecialchars($row['faculty_name']) ?></td>
            <td><?= htmlspecialchars($row['faculty_code']) ?></td>
        </tr>
        <?php } ?>
    </table>
</div>

<!-- Modal Form -->
<div class="modal" id="addModal">
    <div class="modal-content">
        <span class="close-btn" onclick="closeModal()">&times;</span>
        <h2>Add Faculty</h2>
        <form method="POST" action="">
            <label>Faculty Name:</label>
            <input type="text" id="faculty_name" name="faculty_name" placeholder="Enter Faculty Name" oninput="generateFacultyCode()" required>

            <label>Faculty Code:</label>
            <input type="text" id="faculty_code" name="faculty_code" readonly>

            <button type="submit" name="add_faculty" class="submit-btn">Save Faculty</button>
        </form>
    </div>
</div>

</body>
</html>
