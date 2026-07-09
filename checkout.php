<?php

session_start();

include "config/db.php";

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}

$userId = $_SESSION['user']['id'];


/* GET USER CART */

$stmt = $pdo->prepare("
    SELECT
        cart.pizza_id,
        cart.quantity,
        pizzas.name,
        pizzas.price,
        pizzas.image

    FROM cart

    INNER JOIN pizzas
    ON cart.pizza_id = pizzas.id

    WHERE cart.user_id = ?
");

$stmt->execute([$userId]);

$cartItems = $stmt->fetchAll();


/* EMPTY CART PROTECTION */

if (count($cartItems) == 0) {
    header("Location: cart.php");
    exit;
}


/* CALCULATE TOTAL */

$total = 0;

foreach ($cartItems as $item) {
    $total += $item['price'] * $item['quantity'];
}


include "includes/header.php";
include "includes/navbar.php";

?>

<div class="container mt-5 mb-5">

    <h2 class="mb-4">

        💳 Checkout

    </h2>


    <div class="row">


        <!-- CUSTOMER INFORMATION -->


        <div class="col-md-7 mb-4">

            <div class="card shadow">

                <div class="card-header bg-dark text-white">

                    <h4 class="mb-0">

                        Delivery Information

                    </h4>

                </div>


                <div class="card-body p-4">

                    <form
                        action="place_order.php"
                        method="POST"
                    >

                        <div class="mb-3">

                            <label class="form-label">

                                Full Name

                            </label>

                            <input
                                type="text"
                                name="name"
                                class="form-control"
                                value="<?php echo htmlspecialchars($_SESSION['user']['name']); ?>"
                                required
                            >

                        </div>


                        <div class="mb-3">

                            <label class="form-label">

                                Phone Number

                            </label>

                            <input
    type="tel"
    name="phone"
    class="form-control"
    placeholder="Enter 10 digit phone number"
    pattern="[0-9]{10}"
    maxlength="10"
    inputmode="numeric"
    required
>

                        </div>


                        <div class="mb-3">

                            <label class="form-label">

                                Delivery Address

                            </label>

                            <textarea
                                name="address"
                                class="form-control"
                                rows="5"
                                placeholder="Enter complete delivery address"
                                required
                            ></textarea>

                        </div>


                        <button
                            type="submit"
                            class="btn btn-success btn-lg w-100"
                        >
                            Place Order
                        </button>

                    </form>

                </div>

            </div>

        </div>


        <!-- ORDER SUMMARY -->


        <div class="col-md-5 mb-4">

            <div class="card shadow">

                <div class="card-header bg-danger text-white">

                    <h4 class="mb-0">

                        Order Summary

                    </h4>

                </div>


                <div class="card-body">

                    <?php foreach ($cartItems as $item) { ?>

                        <?php

                        $subtotal =
                            $item['price'] *
                            $item['quantity'];

                        ?>

                        <div class="d-flex align-items-center mb-3">

                            <img
                                src="images/<?php echo htmlspecialchars($item['image']); ?>"
                                width="70"
                                height="60"
                                style="object-fit: cover;"
                                class="me-3"
                                alt="<?php echo htmlspecialchars($item['name']); ?>"
                            >


                            <div class="flex-grow-1">

                                <strong>

                                    <?php echo htmlspecialchars($item['name']); ?>

                                </strong>

                                <br>

                                <small class="text-muted">

                                    ₹<?php echo number_format($item['price'], 2); ?>

                                    ×

                                    <?php echo $item['quantity']; ?>

                                </small>

                            </div>


                            <strong>

                                ₹<?php echo number_format($subtotal, 2); ?>

                            </strong>

                        </div>

                        <hr>

                    <?php } ?>


                    <div class="d-flex justify-content-between">

                        <h4>Grand Total</h4>

                        <h4 class="text-danger">

                            ₹<?php echo number_format($total, 2); ?>

                        </h4>

                    </div>


                    <a
                        href="cart.php"
                        class="btn btn-outline-secondary w-100 mt-3"
                    >
                        ← Back To Cart
                    </a>

                </div>

            </div>

        </div>

    </div>

</div>

<?php include "includes/footer.php"; ?>