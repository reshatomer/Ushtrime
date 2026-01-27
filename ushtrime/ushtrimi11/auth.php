<?php
session_start();

/* LOGOUT */
if (isset($_GET['logout'])) {
    session_destroy();
    setcookie("remember","",time()-3600,"/");
    header("Location: index.php");
    exit;
}

/* LOGIN */
$validUser = "admin";
$validPass = "1234";

$username = $_POST['username'] ?? '';
$password = $_POST['password'] ?? '';

if ($username === $validUser && $password === $validPass) {
    $_SESSION['user'] = $username;

    if (isset($_POST['remember'])) {
        setcookie("remember", $username, time()+86400*30, "/");
    }

    header("Location: dashboard.php");
} else {
    header("Location: index.php?error=1");
}
