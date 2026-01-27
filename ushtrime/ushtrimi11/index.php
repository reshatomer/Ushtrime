<?php
session_start();

if (isset($_SESSION['user'])) {
    header("Location: dashboard.php");
    exit;
}

if (isset($_COOKIE['remember'])) {
    $_SESSION['user'] = $_COOKIE['remember'];
    header("Location: dashboard.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
</head>
<body>

<h2>Login</h2>

<form method="POST" action="auth.php">
    Username: <input type="text" name="username" required><br><br>
    Password: <input type="password" name="password" required><br><br>
    <label>
        <input type="checkbox" name="remember"> Remember Me
    </label><br><br>
    <button type="submit">Login</button>
</form>

<?php
if (isset($_GET['error'])) {
    echo "<p style='color:red'>Kredenciale të pasakta</p>";
}
?>

</body>
</html>
