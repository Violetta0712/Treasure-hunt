<?php 
    session_start();
      require_once 'inc/db.php';
    include 'inc/header.php';
    if (empty($_SESSION['user'])) {
        header('Location: index.php');
        exit;
    }
$status = $_GET['status'] ?? null;
$query = $db->prepare("SELECT * FROM events WHERE id IN (SELECT event_id FROM user_events WHERE user_id = ?)");
$query->execute([$_SESSION['user']['user_id']]);
$events = $query->fetchAll(PDO::FETCH_ASSOC);

?>

<main class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-6">

            <!-- Nová hra -->
            <div class="card shadow-sm mb-4">
                <div class="card-body">
                    <h2 class="h4 mb-3 text-center">Nová hra</h2>
                    <form method="post" action ="joinGame.php">
                        <div class="input-group mb-3">
                            <input type="text" placeholder="Kód" id="code" name="code" class="form-control" required>
                            <button type="submit" class="btn btn-primary">Připojit se</button>
                        </div>
                    </form>

                    <?php
                    if (!empty($status)) {
    $alertClass = 'alert-secondary'; // default
    $message = '';

    switch ($status) {
        case 'joined':
            $alertClass = 'alert-success'; // zelená
            $message = 'Úspěšně jste se připojili k nové hře.';
            break;
        case 'already':
            $alertClass = 'alert-info'; // modrá
            $message = 'Již jste připojeni k této hře.';
            break;
        case 'notfound':
            $alertClass = 'alert-danger'; // červená
            $message = 'Neplatný kód hry.';
            break;
        default:
            $alertClass = 'alert-secondary';
            $message = null;
    }

    if ($message) {
        echo '<div class="alert ' . $alertClass . ' mt-3" role="alert">'
             . htmlspecialchars($message) .
             '</div>';
    }
}
                    ?>
                </div>
            </div>

            <!-- Vaše hry -->
            <div class="card shadow-sm">
                <div class="card-body">
                    <h2 class="h4 mb-3">Vaše hry</h2>
                    <?php
                    if ($events){
                        echo '<div class="list-group">';
                        foreach ($events as $event){
                            $query = $db->prepare("SELECT * FROM games WHERE id = ?");
                            $query->execute([$event['game_id']]);
                            $game = $query->fetch(PDO::FETCH_ASSOC);
                            echo '<a href="game.php?event_id=' . $event['id'] . '" class="list-group-item list-group-item-action">';
                            echo htmlspecialchars($game['name']);
                            echo '</a>';
                        }
                        echo '</div>';
                    } else {
                        echo '<p class="text-muted mb-0">Nejste připojeni k žádné hře.</p>';
                    }
                    ?>
                </div>
            </div>

        </div>
    </div>
</main>


<?php
    include 'inc/footer.php';
?>



