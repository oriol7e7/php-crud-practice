<?php
session_start();
require_once __DIR__ . '/../include/startDbConn.php';
$isLoggedIn = false;
$error = false;
if(isset($_SESSION['isLoggedIn']) && $_SESSION['isLoggedIn'] == true ) {
    $isLoggedIn = true;
} else {
    $isLoggedIn = false;
}
if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['user']) && isset($_POST['pass'])) {
    $user = $_POST['user'];
    $pass = $_POST['pass'];
    $isLoggedIn = $controller->authUser($user, $pass);
    if($isLoggedIn) {
        $_SESSION['isLoggedIn'] = true;
        $_SESSION['user'] = $user;
        header('Location: ../index.php');
        exit();
    } else {
        $error = true;
    }
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php if($error): ?>
        <p>ERROR - user incorrect</p>
        <?php endif; ?>
    <?php if($isLoggedIn): ?>
        <form action="logout.proc.php" method="post">
            <input type="hidden" name="logout" value="true">
            <button type="submit">Logout</button>
        </form>
    <?php else: ?>
        <h1>Login</h1>
        <form action="login.php" method="POST">
            <p>user</p>
            <input type="text" required name="user">
            <p>pass</p>
            <input type="password" required name="pass">
            <button type="submit">LOGIN</button>
        </form>
    <?php endif; ?>
</body>
</html>