<?php
session_start();
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $student_id = $_POST['student_id'];
    $password = $_POST['password'];

    $stmt = $conn->prepare(
        "SELECT password_hash FROM students WHERE student_id = ?"
    );
    $stmt->bind_param("s", $student_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($row = $result->fetch_assoc()) {
        if (password_verify($password, $row['password_hash'])) {
            $_SESSION['logged_in'] = true;
            $_SESSION['student_id'] = $student_id;
            header("Location: dashboard.php");
            exit();
        }
    }
    echo "<script>alert('Invalid login');</script>";
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Login</title>
<style>
body{
    background:linear-gradient(135deg,#fce4ec,#f8bbd0);
    font-family:'Segoe UI',sans-serif;
    display:flex;
    justify-content:center;
    align-items:center;
    height:100vh;
}
.box{
    background:white;
    padding:35px;
    width:320px;
    border-radius:16px;
    box-shadow:0 12px 35px rgba(0,0,0,0.15);
    text-align:center;
}
h2{ color:#ad1457; }
input{
    width:100%;
    padding:12px;
    margin:10px 0;
    border-radius:8px;
    border:1px solid #f48fb1;
}
button{
    width:100%;
    padding:12px;
    border:none;
    border-radius:8px;
    background:#e91e63;
    color:white;
    font-weight:bold;
}
a{ display:block; margin-top:15px; color:#ad1457; }
</style>
</head>
<body>

<div class="box">
<h2>Student Login</h2>
<form method="POST">
    <input name="student_id" placeholder="Student ID" required>
    <input type="password" name="password" placeholder="Password" required>
    <button>Login</button>
</form>
<a href="register.php">New user? Register</a>
</div>

</body>
</html>
