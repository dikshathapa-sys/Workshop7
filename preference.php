<?php
session_start();

if (!isset($_SESSION['logged_in'])) {
    header("Location: login.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    setcookie("theme", $_POST['theme'], time() + 86400 * 30, "/");
    header("Location: dashboard.php");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Theme Preference</title>
</head>
<body>
<h2>Select Theme</h2>
<form method="POST">
<select name="theme">
    <option value="light mode">Light Mode</option>
    <option value="dark mode">Dark Mode</option>
</select>
<button>Save</button>
</form>
</body>
</html>
