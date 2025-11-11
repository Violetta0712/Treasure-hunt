<?php

session_start();
require_once 'inc/db.php';


if (!empty($_POST)&& !empty($_POST['username'])){
    $query=$db->prepare("SELECT * FROM users WHERE email =? LIMIT 1");
    $query->execute([$_POST['email']]);
    if ($user=$query->fetch(PDO::FETCH_ASSOC)){
        $error = 'Uživatel s tímto emailem již existuje.';
}
    else {
        $query = $db->prepare("INSERT INTO users (name, email, password) VALUES (?, ?, ?)");
        $query->execute([$_POST['username'], $_POST['email'], $_POST['password']]);
        $_SESSION['user']=[
            'user_id'=>$db->lastInsertId(),
            'username'=>$_POST['username']
        ];
        header('Location: games.php');
    }
}

?><!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Přihlášení</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <main>
    <form method="post" class="container bg-light p-4 rounded shadow-sm mt-5">
    <h2 class="text-center mb-4">Registrovat se</h2>

    <div class="mb-3">
        <label for="username" class="form-label">Jméno:</label>
        <input type="text" id="username" name="username" class="form-control" value="<?php echo htmlspecialchars($_POST['username']??""); ?>" required>
    </div>
    
    <div class="mb-3">
        <label for="username" class="form-label">Email:</label>
        <input type="email" id="email" name="email" class="form-control" value="<?php echo htmlspecialchars($_POST['email']??""); ?>" required>
    </div>

    <div class="mb-3">
        <label for="password" class="form-label">Heslo:</label>
        <input type="password" id="password" name="password" class="form-control" value="" required>
    </div>

    <div class="d-flex justify-content-between">
        <button type="submit" class="btn btn-primary">Registrovat</button>
        <a href="./" class="btn btn-outline-secondary">Zrušit</a>
    </div><?php
    if (!empty ($error)){
       echo '<div class="alert alert-danger mt-3">'.$error.'</div>';
    }
    
    ?>
</form>


    </main>
</body>
</html>