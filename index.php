<!DOCTYPE html>
<html>
<head>
<title>Student Grade Portal</title>
<style>
body{
    margin:0;
    font-family:'Segoe UI',sans-serif;
    height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
    background:linear-gradient(135deg,#fce4ec,#f8bbd0);
}
.card{
    background:white;
    padding:50px;
    border-radius:20px;
    width:380px;
    text-align:center;
    box-shadow:0 15px 40px rgba(0,0,0,0.15);
}
h1{ color:#ad1457; }
p{ color:#555; margin-bottom:30px; }
a{
    display:block;
    padding:14px;
    margin:12px 0;
    text-decoration:none;
    font-weight:bold;
    border-radius:10px;
    color:white;
}
.login{ background:#e91e63; }
.register{ background:#f06292; }
a:hover{ opacity:0.9; }
</style>
</head>
<body>

<div class="card">
    <h1>Student Grade Portal</h1>
    <p>Workshop 7 – Authentication & Cookies</p>
    <a href="login.php" class="login">Login</a>
    <a href="register.php" class="register">Register</a>
</div>

</body>
</html>
