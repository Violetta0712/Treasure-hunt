<?php

session_start();
require_once 'inc/db.php';


if (!empty($_POST)){
    $query=$db->prepare("SELECT * FROM users WHERE email =? LIMIT 1");
    $query->execute([$_POST['email']]);
    if ($user=$query->fetch(PDO::FETCH_ASSOC)){
        if ($user['password'] == $_POST['password']??''){
            $_SESSION['user']=[
                'user_id'=>$user['id'],
                'username'=>$user['name']
            ];
            header('Location: index.php');
            exit();
    }
}
$error = 'Chybný login nebo heslo.';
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
    <h2 class="text-center mb-4">Přihlásit se</h2>

    <div class="mb-3">
        <label for="email" class="form-label">Mail:</label>
        <input type="text" id="email" name="email" class="form-control" value="<?php echo htmlspecialchars($_POST['email']??""); ?>" required>
    </div>

    <div class="mb-3">
        <label for="password" class="form-label">Heslo:</label>
        <input type="password" id="password" name="password" class="form-control" value="" required>
    </div>

    <div class="d-flex justify-content-between">
        <button type="submit" class="btn btn-primary">Přihlásit</button>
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