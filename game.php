<?php  session_start();
      require_once 'inc/db.php';
    include 'inc/header.php';
    $event_id = $_GET['event_id'] ?? null;
    if (empty($_SESSION['user']) || empty($event_id)) {
        header('Location: index.php');
        exit;
    }
    $status = $_GET['status'] ?? null;
    $query = $db->prepare("SELECT * FROM events WHERE id = ? LIMIT 1");
    $query->execute([$event_id]);
    $event = $query->fetch(PDO::FETCH_ASSOC);
    if (!$event) {
        header('Location: index.php');
        exit;
    }
    $selected_puzzle_id = $_GET['selected_puzzle'] ;
    $query = $db->prepare("SELECT * FROM games WHERE id = ? LIMIT 1");
    $query->execute([$event['game_id']]);   
    $game = $query->fetch(PDO::FETCH_ASSOC);
    $query = $db->prepare("SELECT * FROM user_events WHERE user_id = ? AND event_id = ?");
    $query->execute([$_SESSION['user']['user_id'], $event['id']]);
    $user_event = $query->fetch(PDO::FETCH_ASSOC);
    $query = $db->prepare("SELECT * FROM puzzles WHERE game_id = ?");
    $query->execute([$event['game_id']]);
    $puzzles = $query->fetchAll(PDO::FETCH_ASSOC);
    $query = $db->prepare("SELECT * FROM user_event_puzzles WHERE user_id = ? AND event_id = ?");
    $query->execute([ $_SESSION['user']['user_id'], $event['id']]);
    $user_puzzles = $query->fetchAll(PDO::FETCH_ASSOC);
    $solved_ids = [];
    foreach ($user_puzzles as $p) {
        if ($p['solved']) {
            $solved_ids[] = $p['puzzle_id'];
        }
    }
    $available_ids = [];
    foreach ($puzzles as $p) {
       if (empty(array_diff(json_decode($p['prerequisites']), $solved_ids))) {
        $available_ids[] = $p['id'];
    }
    }
?>
<main class="container py-5">
 <?php 
echo '<div class="d-flex justify-content-between align-items-center mb-4">';
echo '<h2 class="mb-0">' . htmlspecialchars($game['name']) . '</h2>';
echo '<a href="games.php" class="btn btn-secondary">Zpět na vaše hry</a>';
echo '</div>';
 if (empty(array_diff($available_ids, $solved_ids))) {
    echo '<div class="alert alert-success" style="font-size: 1.2em; line-height: 1.6; text-align: center; padding: 20px;">
  <p>Dokázali jste to, vyřešili jste všechny mé úkoly a uhodli první písmeno mého jména.</p>
  <p>Dovolte mi, abych se představil, jsem Kosmas, autor naší nejstarší kroniky. Rád se občas vrátím a objevuji příběhy, které se skrývají ve zdech historických míst.</p>
  <p>Děkuji, že jste mi dovolili znovu prožít mé oblíbené příběhy a vrátit se na místa z pražských legend.</p>
  <hr style="margin: 20px 0;">
  <p><strong>A teď můžete jít oslavit svůj úspěch!</strong></p>
  <p>Odměna na vás čeká u <em>rotundy sv. Martina</em>.</p>
</div>
';
 }else {
echo '<div class="row">';

    // Nevyřešené column
    echo '<div class="col-md-6 mb-4">';
    echo '<h3 class="text-primary mb-3">Nevyřešené</h3>';
    echo '<div class="list-group shadow-sm">';
    foreach ($puzzles as $puzzle) {
        if (!in_array($puzzle['id'], $solved_ids) && in_array($puzzle['id'], $available_ids)) {
            echo '<a href="game.php?event_id='.$event['id'].'&selected_puzzle='.$puzzle['id'].'" class="list-group-item list-group-item-action fw-bold mb-2">';
            echo '🕵️ ' . htmlspecialchars($puzzle['name']);
            echo '</a>';
        }
    }
    echo '</div></div>';

    // Vyřešené column
    echo '<div class="col-md-6 mb-4">';
    echo '<h3 class="text-success mb-3">Vyřešené</h3>';
    echo '<div class="list-group shadow-sm">';
    foreach ($puzzles as $puzzle) {
        if (in_array($puzzle['id'], $solved_ids)) {
            echo '<a href="game.php?event_id='.$event['id'].'&selected_puzzle='.$puzzle['id'].'" class="list-group-item list-group-item-action text-muted mb-2">';
            echo '✔️ ' . htmlspecialchars($puzzle['name']);
            echo '</a>';
        }
    }
    echo '</div></div>';

echo '</div>';
if ($status) {
    $alertClass = 'alert-secondary'; // default
    $icon = '';
    $message = '';

    switch ($status) {
        case 'correct':
            $alertClass = 'alert-success';
            $icon = '✅';
            $message = 'Správná odpověď!';
            break;
        case 'wrong':
            $alertClass = 'alert-danger';
            $icon = '❌';
            $message = 'Špatná odpověď, zkuste to znovu.';
            break;
        case 'already':
            $alertClass = 'alert-info';
            $icon = 'ℹ️';
            $message = 'Tento úkol jste již vyřešili.';
            break;
        case 'hint':
            $alertClass = 'alert-warning';
            $icon = '💡';
            $message = 'Nápověda byla přidána k úkolu.';
            break;
        case 'giveup':
            $alertClass = 'alert-secondary';
            $icon = '⚠️';
            $message = 'Úkol byl označen jako vyřešený.';
            break;
    }

    echo '<div class="alert ' . $alertClass . ' mt-3 d-flex align-items-center gap-2" role="alert">';
    echo '<span>' . $icon . '</span>';
    echo '<span>' . htmlspecialchars($message) . '</span>';
    echo '</div>';
}
if (!in_array($selected_puzzle_id, $available_ids))
    {
        $selected_puzzle_id = null;
    }

 if ($selected_puzzle_id){
    $query = $db->prepare("SELECT * FROM puzzles WHERE id = ? LIMIT 1");
    $query->execute([$selected_puzzle_id]); 
    $selected_puzzle = $query->fetch(PDO::FETCH_ASSOC);
    $query = $db->prepare("SELECT * FROM user_event_puzzles WHERE user_id = ? AND event_id = ? AND puzzle_id = ?");
    $query->execute([ $_SESSION['user']['user_id'], $event['id'], $selected_puzzle_id]);
    $selected_up = $query->fetch(PDO::FETCH_ASSOC);
    echo '<div class="card mb-4 shadow-sm">';
echo '<div class="card-body">';
echo '<h2 class="card-title mb-3">Detail úkolu</h2>';
echo '<h4 class="mb-3">' . htmlspecialchars($selected_puzzle['name']) . '</h4>';
echo '<p class="mb-4">' . $selected_puzzle['question'] . '</p>';

if ($selected_up['solved'] === 0) {
    // Answer form
    echo '<form action="submitAnswer.php" method="post" class="mb-3">';
    echo '<input type="hidden" name="event_id" value="' . htmlspecialchars($event['id']) . '">';
    echo '<input type="hidden" name="puzzle_id" value="' . htmlspecialchars($selected_puzzle['id']) . '">';
    echo '<div class="input-group mb-3">';
    echo '<input type="text" name="answer" class="form-control" placeholder="Vaše odpověď">';
    echo '<button type="submit" class="btn btn-primary">Odeslat</button>';
    echo '</div>';
    echo '</form>';

    // Hint
    if ($selected_up['hints'] === 1) {
        echo '<div class="alert alert-warning mb-3">' . $selected_puzzle['hint'] . '</div>';
    } else {
        echo '<form id="hintForm" action="getHint.php" method="post" class="mb-3">';
echo '<input type="hidden" name="event_id" value="' . htmlspecialchars($event['id']) . '">';
echo '<input type="hidden" name="puzzle_id" value="' . htmlspecialchars($selected_puzzle['id']) . '">';
echo '<button type="button" onclick="confirmHint(\'hintForm\')" class="btn btn-outline-warning w-100">Získat nápovědu</button>';
echo '</form>';


    }

    // Give up
    echo '<form id="giveUpForm" action="giveUp.php" method="post">';
echo '<input type="hidden" name="event_id" value="' . htmlspecialchars($event['id']) . '">';
echo '<input type="hidden" name="puzzle_id" value="' . htmlspecialchars($selected_puzzle['id']) . '">';
echo '<button type="button" onclick="confirmGiveUp(\'giveUpForm\')" class="btn btn-outline-danger w-100">Vzdát se</button>';
echo '</form>';

}else {
    echo '<div class="alert alert-success">Tento úkol jste již vyřešili.</div>';
    echo '<h5 class="mt-4">Správná odpověď:</h5>';
    echo '<p class="fw-bold">' . htmlspecialchars($selected_puzzle['answer']) . '</p>';
}

// After the solved/unsolved logic, but before closing the card-body
$imagePath = 'img/' . $selected_puzzle['id'] . 'l.JPG';
$imagePath2 = 'img/' . $selected_puzzle['id'] . 'q.jpg';

if (file_exists($imagePath2)) {
    echo '<div class="mt-4 text-center">';
    echo '<img src="' . htmlspecialchars($imagePath2) . '" alt="Obrázek otázky" class="img-fluid rounded shadow-sm">';
    echo '</div>';
}
if (file_exists($imagePath)) {
    echo '<div class="mt-4 text-center">';
    echo '<img src="' . htmlspecialchars($imagePath) . '" alt="Obrázek úkolu" class="img-fluid rounded shadow-sm">';
    echo '</div>';
}



echo '</div>'; // card-body
echo '</div>';

 }}
 ?>
</main>

    <?php
    include 'inc/footer.php';
?>