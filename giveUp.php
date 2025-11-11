<?php 
session_start();
require_once 'inc/db.php';
if (empty($_SESSION['user'])) {
    header('Location: index.php');
    exit;
}
if ($_POST) {
$event_id = $_POST['event_id'];
$puzzle_id = $_POST['puzzle_id'];
if ($event_id&&$puzzle_id) {
$query = $db->prepare("SELECT * FROM user_event_puzzles WHERE event_id = ? AND puzzle_id = ? AND user_id = ?");
$query->execute([$event_id, $puzzle_id, $_SESSION['user']['user_id']]);
$user_puzzle = $query->fetch(PDO::FETCH_ASSOC);
if ($user_puzzle['solved']==1) {
     header('Location: game.php?event_id=' . urlencode($event_id) . '&selected_puzzle=' . urlencode($puzzle_id) . '&status=already');
        exit;
}else {
    $query = $db->prepare("UPDATE user_event_puzzles SET hints= 0 WHERE event_id = ? AND puzzle_id = ? AND user_id = ?");
    $query->execute([$event_id, $puzzle_id, $_SESSION['user']['user_id']]);
    $query = $db->prepare("UPDATE user_event_puzzles SET solved= 1 WHERE event_id = ? AND puzzle_id = ? AND user_id = ?");
    $query->execute([$event_id, $puzzle_id, $_SESSION['user']['user_id']]);
    header('Location: game.php?event_id=' . urlencode($event_id) . '&selected_puzzle=' . urlencode($puzzle_id) . '&status=giveup');
    exit;
}
 }}
header('Location: index.php');
