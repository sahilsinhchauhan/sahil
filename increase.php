<?php

session_start();
include "config/db.php";

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}

if (
    !isset($_GET['id']) ||
    !is_numeric($_GET['id'])
) {
    header("Location: cart.php");
    exit;
}

$cartId = (int) $_GET['id'];
$userId = $_SESSION['user']['id'];

$stmt = $pdo->prepare("
    UPDATE cart
    SET quantity = quantity + 1
    WHERE id = ?
    AND user_id = ?
");

$stmt->execute([
    $cartId,
    $userId
]);

header("Location: cart.php");
exit;

?>