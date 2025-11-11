<?php
session_start();

?><!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Treasure Hunt</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="d-flex justify-content-center align-items-center vh-100 bg-light">
    <div class="text-center">
        <?php
            if (!empty($_SESSION['user'])){
                header('Location: games.php');
            } else {
                echo '<a href="login.php" class="btn btn-primary btn-lg">Přihlásit se</a>
                <a href="register.php" class="btn btn-primary btn-lg">Registrovat se</a>';
            }
        ?>
    </div>
</body>
</html>