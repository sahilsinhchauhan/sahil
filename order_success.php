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


/* CHECK ORDER OWNERSHIP */

$stmt = $pdo->prepare("
    SELECT id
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

    header("Location: orders.php");
    exit;

}


include "includes/header.php";
include "includes/navbar.php";

?>

<div class="container mt-5 mb-5">

    <div class="row justify-content-center">

        <div class="col-md-7">

            <div class="card shadow text-center">

                <div class="card-body p-5">

                    <div style="font-size:80px;">
                        ✅
                    </div>

                    <h2 class="text-success">
                        Order Placed Successfully!
                    </h2>

                    <p class="text-muted">
                        Thank you for ordering from Pizza Shop.
                    </p>

                    <div class="alert alert-success">

                        Your Order ID is

                        <strong>
                            #<?php echo $orderId; ?>
                        </strong>

                    </div>

                    <a
                        href="order_details.php?id=<?php echo $orderId; ?>"
                        class="btn btn-success"
                    >
                        View Order
                    </a>

                    <a
                        href="menu.php"
                        class="btn btn-primary"
                    >
                        Continue Shopping
                    </a>

                </div>

            </div>

        </div>

    </div>

</div>

<?php include "includes/footer.php"; ?>