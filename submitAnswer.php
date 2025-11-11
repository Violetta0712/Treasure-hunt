<?php
session_start();
if (empty($_SESSION['user'])) {
    header('Location: index.php');
    exit;
}
require_once 'inc/db.php';

if ($_POST) {
    $puzzle_id = $_POST['puzzle_id'] ?? null;
    $event_id  = $_POST['event_id'] ?? null;
    $answer    = $_POST['answer'] ?? null;

    if ($puzzle_id && $event_id && $answer) {
        $query = $db->prepare("SELECT * FROM puzzles WHERE id = ? LIMIT 1");
        $query->execute([$puzzle_id]);
        $puzzle = $query->fetch(PDO::FETCH_ASSOC);

        if ($puzzle) {
            $query = $db->prepare("SELECT * FROM user_event_puzzles WHERE user_id = ? AND event_id = ? AND puzzle_id = ? LIMIT 1");
            $query->execute([$_SESSION['user']['user_id'], $event_id, $puzzle_id]);
            $user_puzzle = $query->fetch(PDO::FETCH_ASSOC);
            if ($user_puzzle['solved']==1) {
                header('Location: game.php?event_id=' . urlencode($event_id) . '&selected_puzzle=' . urlencode($puzzle_id) . '&status=already');
                exit;
            }
            if (trim(strtolower($puzzle['answer'])) === trim(strtolower($answer))) {
                // Correct answer → mark as solved
                $query = $db->prepare("
                    UPDATE user_event_puzzles 
                    SET solved = 1 
                    WHERE user_id = ? AND event_id = ? AND puzzle_id = ?
                ");
                $query->execute([$_SESSION['user']['user_id'], $event_id, $puzzle_id]);

                // Redirect back with "success" flag
                header('Location: game.php?event_id=' . urlencode($event_id) . '&selected_puzzle=' . urlencode($puzzle_id) . '&status=correct');
                exit;
            } else {
                // Wrong answer → redirect back with "wrong" flag
                header('Location: game.php?event_id=' . urlencode($event_id) . '&selected_puzzle=' . urlencode($puzzle_id) . '&status=wrong');
                exit;
            }
        }
    }
}

header('Location: games.php');


