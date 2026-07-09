<?php

session_start();
include "config/db.php";

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: menu.php");
    exit;
}

if (
    !isset($_POST['pizza_id']) ||
    !is_numeric($_POST['pizza_id'])
) {
    header("Location: menu.php");
    exit;
}

$userId = $_SESSION['user']['id'];
$pizzaId = (int) $_POST['pizza_id'];


/* CHECK PIZZA */

$pizzaStmt = $pdo->prepare("
    SELECT id
    FROM pizzas
    WHERE id = ?
");

$pizzaStmt->execute([$pizzaId]);

if (!$pizzaStmt->fetch()) {
    header("Location: menu.php");
    exit;
}


/* CHECK CART */

$check = $pdo->prepare("
    SELECT id, quantity
    FROM cart
    WHERE user_id = ?
    AND pizza_id = ?
");

$check->execute([
    $userId,
    $pizzaId
]);

$cartItem = $check->fetch();


if ($cartItem) {

    $update = $pdo->prepare("
        UPDATE cart
        SET quantity = quantity + 1
        WHERE id = ?
        AND user_id = ?
    ");

    $update->execute([
        $cartItem['id'],
        $userId
    ]);

} else {

    $insert = $pdo->prepare("
        INSERT INTO cart
        (user_id, pizza_id, quantity)
        VALUES (?, ?, 1)
    ");

    $insert->execute([
        $userId,
        $pizzaId
    ]);
}

header("Location: cart.php");
exit;

?>