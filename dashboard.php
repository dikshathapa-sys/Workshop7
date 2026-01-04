<?php
session_start();

if (!isset($_SESSION['logged_in'])) {
    header("Location: login.php");
    exit();
}

$theme = $_COOKIE['theme'] ?? "light mode";
?>
<!DOCTYPE html>
<html>
<head>
<title>Dashboard</title>
<style>
body{
    font-family:'Segoe UI',sans-serif;
    background: <?= $theme=="dark mode" ? "#212121" : "#fce4ec" ?>;
    color: <?= $theme=="dark mode" ? "#fff" : "#880e4f" ?>;
}
.container{
    background:white;
    padding:40px;
    max-width:600px;
    margin:60px auto;
    border-radius:20px;
    box-shadow:0 15px 40px rgba(0,0,0,0.15);
    color:#333;
}
a{
    margin-right:15px;
    font-weight:bold;
    color:#e91e63;
    text-decoration:none;
}
</style>
</head>
<body>

<div class="container">
<h2>Welcome <?= htmlspecialchars($_SESSION['student_id']) ?></h2>
<p>Current Theme: <b><?= strtoupper($theme) ?></b></p>

<a href="preference.php">Change Theme</a>
<a href="logout.php">Logout</a>
</div>

</body>
</html>
