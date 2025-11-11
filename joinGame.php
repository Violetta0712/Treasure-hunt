<?php 
    session_start();
      require_once 'inc/db.php';
    include 'inc/header.php';
    if (empty($_SESSION['user'])) {
        header('Location: index.php');
        exit;
    }
    if (!empty($_POST['code'])) {
    $query = $db->prepare("SELECT * FROM events WHERE code = ? LIMIT 1");
    $query->execute([$_POST['code']]);
    $event = $query->fetch(PDO::FETCH_ASSOC);

    if ($event) {
        $query = $db->prepare("SELECT * FROM user_events WHERE user_id = ? AND event_id = ?");
        $query->execute([$_SESSION['user']['user_id'], $event['id']]);
        $exists = $query->fetch(PDO::FETCH_ASSOC);
        if (!$exists) {
            $query = $db->prepare("INSERT INTO user_events (user_id, event_id) VALUES (?, ?)");
            $query->execute([$_SESSION['user']['user_id'], $event['id']]);

            $query = $db->prepare("SELECT * FROM puzzles WHERE game_id = ?");
            $query->execute([$event['game_id']]);
            $puzzles = $query->fetchAll(PDO::FETCH_ASSOC);

            foreach ($puzzles as $puzzle) {
                $query = $db->prepare("INSERT INTO user_event_puzzles (user_id, event_id, puzzle_id) VALUES (?, ?, ?)");
                $query->execute([$_SESSION['user']['user_id'], $event['id'], $puzzle['id']]);
            }
            header('Location: games.php?status=joined');
            exit;
        }else {
            header('Location: games.php?status=already');
            exit;
        }
    } else {
        header('Location: games.php?status=notfound');
        exit;
    }
}
    header('Location: games.php');
    exit;