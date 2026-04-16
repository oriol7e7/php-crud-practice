<?php
session_start();
if(!isset($_SESSION['isLoggedIn']) || $_SESSION['isLoggedIn'] == false) {
    header('Location: autors.php');
    exit();
}
require_once __DIR__ . '/../model/Autor.php';
require_once __DIR__ . '/../include/startDbConn.php';
$error = false;
if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['nom']) && isset($_POST['nac'])) {
    $name = $_POST['nom'];
    $nac = $_POST['nac'];
    $author = new Autor(null, $name, $nac);
    $res = $controller->addAuthor($author);
    if($res) {
        header('Location: autors.php?msg=Success');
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
    <h1>Crea un autor</h1>
    <?php if($error): ?>
        <p>Error, no es pot afegir l'autor</p>
    <?php endif;?>
    <form action="" method="POST">
        <p>
            Posa el nom de l'autor
        </p>
        <input type="text" required name="nom">
         <p>
            Posa la nacionalitat
        </p>
        <input type="text" required name="nac">
        <button type="submit">Enviar</button>
    </form>
</body>
</html>