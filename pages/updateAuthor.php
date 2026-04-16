<?php
session_start();
if(!isset($_SESSION['isLoggedIn']) || $_SESSION['isLoggedIn'] == false) {
    header('Location: autors.php');
    exit();
}
require_once __DIR__ . '/../model/Autor.php';
require_once __DIR__ . '/../include/startDbConn.php';
$error = false;
if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['nom']) && isset($_POST['nac']) && isset($_POST['id'])) {
    $name = $_POST['nom'];
    $nac = $_POST['nac'];
    $id = $_POST['id'];
    $author = new Autor($id, $name, $nac);
    $res = $controller->modifyAuthor($author);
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
    <h1>Modifica un autor</h1>
    <?php if($error): ?>
        <p>Error, no es pot modificar l'autor</p>
    <?php endif;?>
    <?php foreach($controller->getAuthors() as $a): ?>
    <form action="" method="POST">
        <p>
            Posa el nou nom de l'autor
        </p>
        <?php
        echo "<input type='text' required name='nom' value='" . $a->nom ."'>";
        ?>
        
         <p>
            Posa la nova nacionalitat
        </p>
        <?php
        echo "<input type='text' required name='nac' value='" . $a->nacionalidad ."'>";
        echo "<input type='hidden' required name='id' value='" . $a->id ."'>";
        ?>
        <button type="submit">Enviar</button>
        </form>
    <?php endforeach;?>
    
</body>
</html>