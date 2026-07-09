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

    header("Location: orders.php");
    exit;

}


$orderId = (int) $_GET['id'];

$userId = $_SESSION['user']['id'];


/* GET ORDER */

$stmt = $pdo->prepare("

    SELECT *

    FROM orders

    WHERE id = ?

    AND user_id = ?

");


$stmt->execute([

    $orderId,

    $userId

]);


$order = $stmt->fetch();


if (!$order) {

    die("Order not found.");

}


/* GET ITEMS */

$itemStmt = $pdo->prepare("

    SELECT

        order_items.*,

        pizzas.name AS pizza_name,

        pizzas.image

    FROM order_items

    JOIN pizzas

    ON order_items.pizza_id = pizzas.id

    WHERE order_items.order_id = ?

");


$itemStmt->execute([$orderId]);


$items = $itemStmt->fetchAll();


include "includes/header.php";

include "includes/navbar.php";

?>


<div class="container mt-5 mb-5">


<div class="d-flex justify-content-between align-items-center mb-4">


<h2>

Order #<?php echo $order['id']; ?>

</h2>


<a
href="orders.php"
class="btn btn-secondary"
>

← My Orders

</a>


</div>



<div class="row">


<div class="col-md-5 mb-4">


<div class="card shadow">


<div class="card-header bg-dark text-white">


<h4>

Delivery Information

</h4>


</div>


<div class="card-body">


<p>


<strong>Name:</strong>


<?php

echo htmlspecialchars(
    $order['customer_name']
);

?>


</p>



<p>


<strong>Phone:</strong>


<?php

echo htmlspecialchars(
    $order['phone']
);

?>


</p>



<p>


<strong>Address:</strong>


<?php

echo nl2br(
    htmlspecialchars(
        $order['address']
    )
);

?>


</p>



<p>


<strong>Order Date:</strong>


<?php echo $order['created_at']; ?>


</p>



<p>


<strong>Status:</strong>


<?php

echo htmlspecialchars(
    $order['status']
);

?>


</p>


</div>


</div>


</div>



<div class="col-md-7 mb-4">


<div class="card shadow">


<div class="card-header bg-danger text-white">


<h4>

Order Summary

</h4>


</div>


<div class="card-body">


<div class="table-responsive">


<table class="table table-bordered align-middle">


<thead>


<tr>

<th>Pizza</th>

<th>Price</th>

<th>Qty</th>

<th>Total</th>

</tr>


</thead>


<tbody>


<?php foreach ($items as $item) { ?>


<tr>


<td>


<img
src="images/<?php echo htmlspecialchars($item['image']); ?>"
width="60"
height="50"
style="object-fit:cover;"
class="me-2"
>


<?php

echo htmlspecialchars(
    $item['pizza_name']
);

?>


</td>



<td>


₹<?php echo number_format($item['price'], 2); ?>


</td>



<td>


<?php echo $item['quantity']; ?>


</td>



<td>


₹<?php

echo number_format(

    $item['price'] *
    $item['quantity'],

    2

);

?>


</td>


</tr>


<?php } ?>


</tbody>


</table>


</div>



<div class="text-end">


<h3>


Total:

₹<?php echo number_format($order['total'], 2); ?>


</h3>


</div>


</div>


</div>


</div>


</div>


</div>


<?php include "includes/footer.php"; ?>