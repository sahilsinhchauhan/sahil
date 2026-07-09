<?php

session_start();
include "config/db.php";

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}

$userId = $_SESSION['user']['id'];

$stmt = $pdo->prepare("
    DELETE FROM cart
    WHERE user_id = ?
");

$stmt->execute([$userId]);

header("Location: cart.php");
exit;

?>