<?php
session_start();
include 'conn.php'; // connect to database

// If already logged in, redirect
if (isset($_SESSION['role'])) {
    if ($_SESSION['role'] === 'admin') {
        header("Location: dashboard.php");
        exit;
    } elseif ($_SESSION['role'] === 'student') {
        header("Location: student_dashboard.php");
        exit;
    }
}

// Handle Login
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $role = $_POST['role'];
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    if ($role === "admin") {
        // Fixed admin credentials
        if ($username === "admin" && $password === "admin123") {
            $_SESSION['role'] = "admin";
            $_SESSION['username'] = "admin";
            header("Location: dashboard.php");
            exit;
        } else {
            $error = "Invalid admin username or password!";
        }
    } elseif ($role === "student") {
        // Validate student login from database
        $sql = "SELECT * FROM student WHERE matric_number='$username'";
        $result = mysqli_query($conn, $sql);

        if (mysqli_num_rows($result) == 1) {
            $student = mysqli_fetch_assoc($result);

            // Verify hashed password
            if (password_verify($password, $student['password'])) {
                $_SESSION['role'] = "student";
                $_SESSION['student_id'] = $student['student_id'];
                $_SESSION['student_name'] = $student['student_name'];
                header("Location: student_dashboard.php");
                exit;
            } else {
                $error = "Invalid student password!";
            }
        } else {
            $error = "Student not found!";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login Portal</title>
<style>
    * { box-sizing: border-box; }
    body {
        font-family: "Poppins", sans-serif;
        background: linear-gradient(135deg, #6a11cb, #2575fc);
        height: 100vh;
        margin: 0;
        display: flex;
        justify-content: center;
        align-items: center;
        color: #333;
    }

    .container {
        background: #fff;
        width: 380px;
        padding: 40px;
        border-radius: 20px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        text-align: center;
        animation: fadeIn 0.5s ease-in-out;
    }

    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }

    h2 {
        margin-bottom: 25px;
        background: linear-gradient(135deg, #6a11cb, #2575fc);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        font-size: 26px;
    }

    .role-btns {
        display: flex;
        justify-content: space-between;
        margin-bottom: 25px;
    }

    .role-btn {
        flex: 1;
        margin: 0 5px;
        padding: 12px;
        border-radius: 8px;
        border: none;
        cursor: pointer;
        font-weight: bold;
        transition: all 0.3s;
        background: #f0f0f0;
        color: #333;
    }

    .role-btn.active {
        background: #2575fc;
        color: #fff;
        box-shadow: 0 4px 10px rgba(37,117,252,0.4);
    }

    form {
        display: none;
        margin-top: 10px;
    }

    form.active {
        display: block;
        animation: fadeIn 0.3s ease-in-out;
    }

    input {
        width: 100%;
        padding: 12px;
        margin: 8px 0;
        border: 1px solid #ccc;
        border-radius: 8px;
        font-size: 15px;
    }

    button.submit-btn {
        width: 100%;
        padding: 12px;
        background: #2575fc;
        border: none;
        border-radius: 8px;
        color: #fff;
        font-weight: bold;
        cursor: pointer;
        transition: 0.3s;
    }

    button.submit-btn:hover {
        background: #6a11cb;
    }

    .error {
        color: red;
        font-size: 14px;
        margin-top: 10px;
    }
</style>

<script>
function showForm(role) {
    document.getElementById('adminForm').classList.remove('active');
    document.getElementById('studentForm').classList.remove('active');
    document.getElementById('adminBtn').classList.remove('active');
    document.getElementById('studentBtn').classList.remove('active');

    document.getElementById(role + 'Form').classList.add('active');
    document.getElementById(role + 'Btn').classList.add('active');
}
</script>
</head>
<body>

<div class="container">
    <h2>Login Portal</h2>

    <div class="role-btns">
        <button id="adminBtn" class="role-btn active" onclick="showForm('admin')">Admin</button>
        <button id="studentBtn" class="role-btn" onclick="showForm('student')">Student</button>
    </div>

    <?php if(isset($error)) { echo "<p class='error'>$error</p>"; } ?>

    <!-- Admin Login -->
    <form id="adminForm" class="active" method="POST">
        <input type="hidden" name="role" value="admin">
        <input type="text" name="username" placeholder="Admin Username" required>
        <input type="password" name="password" placeholder="Password" required>
        <button class="submit-btn" type="submit">Login as Admin</button>
    </form>

    <!-- Student Login -->
    <form id="studentForm" method="POST">
        <input type="hidden" name="role" value="student">
        <input type="text" name="username" placeholder="Matric Number" required>
        <input type="password" name="password" placeholder="Password" required>
        <button class="submit-btn" type="submit">Login as Student</button>
    </form>
</div>

</body>
</html>
