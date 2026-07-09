<?php

session_start();

include "config/db.php";


/* CHECK USER LOGIN */

if (!isset($_SESSION['user'])) {

    header("Location: login.php");
    exit;

}


/* GET LOGGED IN USER ID */

$userId = $_SESSION['user']['id'];


/* GET USER ORDERS */

$stmt = $pdo->prepare("

    SELECT *

    FROM orders

    WHERE user_id = ?

    ORDER BY id DESC

");


$stmt->execute([$userId]);


$orders = $stmt->fetchAll();


/* INCLUDE HEADER AND NAVBAR */

include "includes/header.php";

include "includes/navbar.php";

?>


<div class="container mt-5 mb-5">


    <div class="d-flex justify-content-between align-items-center mb-4">


        <h2>

            📦 My Orders

        </h2>


        <a
            href="menu.php"
            class="btn btn-danger"
        >

            🍕 Order More Pizza

        </a>


    </div>



    <div class="card shadow">


        <div class="card-body">


            <div class="table-responsive">


                <table class="table table-bordered table-hover align-middle">


                    <thead class="table-dark">


                        <tr>

                            <th>Order ID</th>

                            <th>Total</th>

                            <th>Status</th>

                            <th>Date</th>

                            <th>Action</th>

                        </tr>


                    </thead>


                    <tbody>


                    <?php if (count($orders) > 0) { ?>


                        <?php foreach ($orders as $order) { ?>


                            <tr>


                                <!-- ORDER ID -->


                                <td>

                                    #<?php echo $order['id']; ?>

                                </td>



                                <!-- ORDER TOTAL -->


                                <td>

                                    ₹<?php echo number_format($order['total'], 2); ?>

                                </td>



                                <!-- ORDER STATUS -->


                                <td>


                                    <?php


                                    $status = $order['status'];


                                    if ($status == "Pending") {


                                        $badge = "warning";


                                    } elseif ($status == "Preparing") {


                                        $badge = "info";


                                    } elseif ($status == "Out for Delivery") {


                                        $badge = "primary";


                                    } elseif ($status == "Delivered") {


                                        $badge = "success";


                                    } elseif ($status == "Cancelled") {


                                        $badge = "danger";


                                    } else {


                                        $badge = "secondary";


                                    }


                                    ?>


                                    <span
                                        class="badge bg-<?php echo $badge; ?>"
                                    >

                                        <?php echo htmlspecialchars($status); ?>

                                    </span>


                                </td>



                                <!-- ORDER DATE -->


                                <td>

                                    <?php echo $order['created_at']; ?>

                                </td>



                                <!-- VIEW DETAILS BUTTON -->


                                <td>


                                    <a
                                        href="order_details.php?id=<?php echo $order['id']; ?>"
                                        class="btn btn-primary btn-sm"
                                    >

                                        View Details

                                    </a>


                                </td>


                            </tr>


                        <?php } ?>


                    <?php } else { ?>


                        <tr>


                            <td
                                colspan="5"
                                class="text-center py-5"
                            >


                                <h4>

                                    📦 No Orders Found

                                </h4>


                                <p class="text-muted">

                                    You have not placed any orders yet.

                                </p>


                                <a
                                    href="menu.php"
                                    class="btn btn-danger"
                                >

                                    🍕 Explore Menu

                                </a>


                            </td>


                        </tr>


                    <?php } ?>


                    </tbody>


                </table>


            </div>


        </div>


    </div>


</div>


<?php

include "includes/footer.php";

?>