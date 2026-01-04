<?php
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $student_id = $_POST['student_id'];
    $full_name = $_POST['full_name'];
    $password = password_hash($_POST['password'], PASSWORD_BCRYPT);

    $stmt = $conn->prepare(
        "INSERT INTO students (student_id, full_name, password_hash) VALUES (?, ?, ?)"
    );
    $stmt->bind_param("sss", $student_id, $full_name, $password);

    if ($stmt->execute()) {
        header("Location: login.php");
        exit();
    }
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Register</title>
<style>
body{
    background:linear-gradient(135deg,#fce4ec,#f8bbd0);
    font-family:'Segoe UI',sans-serif;
    display:flex;
    justify-content:center;
    align-items:center;
    height:100vh;
}
.card{
    background:white;
    padding:40px;
    width:340px;
    border-radius:18px;
    box-shadow:0 15px 40px rgba(0,0,0,0.15);
    text-align:center;
}
h2{ color:#ad1457; }
input{
    width:100%;
    padding:12px;
    margin:8px 0;
    border-radius:8px;
    border:1px solid #f48fb1;
}
button{
    width:100%;
    padding:14px;
    border:none;
    border-radius:10px;
    background:#e91e63;
    color:white;
    font-weight:bold;
}
a{ display:block; margin-top:15px; color:#ad1457; }
</style>
</head>
<body>

<div class="card">
<h2>Register</h2>
<form method="POST">
    <input name="student_id" placeholder="Student ID" required>
    <input name="full_name" placeholder="Full Name" required>
    <input type="password" name="password" placeholder="Password" required>
    <button>Create Account</button>
</form>
<a href="login.php">Back to Login</a>
</div>

</body>
</html>
