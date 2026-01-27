<?php
session_start();

if (!isset($_SESSION['user'])) {
    if (isset($_COOKIE['remember'])) {
        $_SESSION['user'] = $_COOKIE['remember'];
    } else {
        header("Location: index.php");
        exit;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
</head>
<body>

<h1>Dashboard</h1>
<p>Mirë se erdhe, <?= $_SESSION['user'] ?></p>

<a href="auth.php?logout=1">Logout</a>

</body>
</html>
