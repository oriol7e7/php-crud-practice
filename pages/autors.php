<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
session_start();
$isLogged = false;
if(isset($_SESSION['isLoggedIn']) && $_SESSION['isLoggedIn'] == true) {
    $isLogged = true;
}
require_once __DIR__ . '/../include/startDbConn.php';
require_once __DIR__ . '/../model/Autor.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Autors</h1>
     <?php
        if (isset($_GET['msg'])) {
            $missatge = $_GET['msg'];
            echo htmlspecialchars($missatge);
        }
        ?>
    <?php
    $autors = $controller->getAuthors();
    foreach($autors as $a) {
        echo $a->toCard();
    }
    ?>
    <?php if($isLogged): ?>
    <section>
        <a href="createAuthor.php">Crear autor</a>
        <a href="updateAuthor.php">Editar autor</a>
        <a href="deleteAuthor.php">Eliminar autor</a>
    </section>
    <?php endif; ?>
</body>
</html>