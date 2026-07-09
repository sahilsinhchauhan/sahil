<?php

session_start();

include "config/db.php";


if (!isset($_SESSION['user'])) {

    header("Location: login.php");
    exit;

}


if ($_SERVER["REQUEST_METHOD"] != "POST") {

    header("Location: checkout.php");
    exit;

}


$user = $_SESSION['user']['id'];

$name = trim($_POST['name']);

$phone = trim($_POST['phone']);

$address = trim($_POST['address']);


if (
    $name == "" ||
    $phone == "" ||
    $address == ""
) {

    die("Please fill all checkout fields.");

}


if (!preg_match('/^[0-9]{10}$/', $phone)) {

    die("Please enter a valid 10 digit phone number.");

}


if (strlen($name) < 2) {

    die("Please enter a valid name.");

}


if (strlen($address) < 10) {

    die("Please enter a complete delivery address.");

}

$stmt = $pdo->prepare("

    SELECT

        cart.pizza_id,

        cart.quantity,

        pizzas.price

    FROM cart

    JOIN pizzas
    ON pizzas.id = cart.pizza_id

    WHERE cart.user_id = ?

");


$stmt->execute([$user]);


$cart = $stmt->fetchAll();


if (count($cart) == 0) {

    header("Location: cart.php");
    exit;

}


$total = 0;


foreach ($cart as $item) {

    $total +=
        $item['price'] *
        $item['quantity'];

}


try {


    $pdo->beginTransaction();


    $insertOrder = $pdo->prepare("

        INSERT INTO orders

        (
            user_id,
            customer_name,
            phone,
            address,
            total,
            status
        )

        VALUES (?, ?, ?, ?, ?, 'Pending')

    ");


    $insertOrder->execute([

        $user,

        $name,

        $phone,

        $address,

        $total

    ]);


    $orderId = $pdo->lastInsertId();


    $insertItem = $pdo->prepare("

        INSERT INTO order_items

        (
            order_id,
            pizza_id,
            price,
            quantity
        )

        VALUES (?, ?, ?, ?)

    ");


    foreach ($cart as $item) {


        $insertItem->execute([

            $orderId,

            $item['pizza_id'],

            $item['price'],

            $item['quantity']

        ]);


    }


    $clearCart = $pdo->prepare("

        DELETE FROM cart

        WHERE user_id = ?

    ");


    $clearCart->execute([$user]);


    $pdo->commit();


    header(

        "Location: order_success.php?id=" .
        $orderId

    );

    exit;


} catch (Exception $e) {


    if ($pdo->inTransaction()) {

        $pdo->rollBack();

    }


    die(

        "Order Failed: " .
        $e->getMessage()

    );


}

?>