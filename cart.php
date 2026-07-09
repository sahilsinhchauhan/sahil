<?php

session_start();

include "config/db.php";

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}

$userId = $_SESSION['user']['id'];

$stmt = $pdo->prepare("
    SELECT
        cart.id AS cart_id,
        cart.quantity,
        pizzas.id AS pizza_id,
        pizzas.name,
        pizzas.price,
        pizzas.image,
        pizzas.category

    FROM cart

    INNER JOIN pizzas
    ON cart.pizza_id = pizzas.id

    WHERE cart.user_id = ?

    ORDER BY cart.id DESC
");

$stmt->execute([$userId]);

$cartItems = $stmt->fetchAll();

$total = 0;

foreach ($cartItems as $item) {
    $total += $item['price'] * $item['quantity'];
}

include "includes/header.php";
include "includes/navbar.php";

?>

<div class="container mt-5 mb-5">

    <div class="d-flex justify-content-between align-items-center mb-4">

        <h2>🛒 My Cart</h2>

        <?php if (count($cartItems) > 0) { ?>

            <a
                href="clear_cart.php"
                class="btn btn-outline-danger"
                onclick="return confirm('Are you sure you want to clear your cart?')"
            >
                Clear Cart
            </a>

        <?php } ?>

    </div>


    <?php if (count($cartItems) > 0) { ?>

        <div class="card shadow">

            <div class="card-body">

                <div class="table-responsive">

                    <table class="table table-bordered align-middle">

                        <thead class="table-dark">

                            <tr>

                                <th>Image</th>

                                <th>Pizza</th>

                                <th>Price</th>

                                <th>Quantity</th>

                                <th>Subtotal</th>

                                <th>Action</th>

                            </tr>

                        </thead>

                        <tbody>

                            <?php foreach ($cartItems as $item) { ?>

                                <?php

                                $subtotal =
                                    $item['price'] *
                                    $item['quantity'];

                                ?>

                                <tr>

                                    <td>

                                        <img
                                            src="images/<?php echo htmlspecialchars($item['image']); ?>"
                                            width="100"
                                            height="75"
                                            style="object-fit: cover;"
                                            alt="<?php echo htmlspecialchars($item['name']); ?>"
                                        >

                                    </td>


                                    <td>

                                        <strong>

                                            <?php echo htmlspecialchars($item['name']); ?>

                                        </strong>

                                        <br>

                                        <span class="badge bg-success">

                                            <?php echo htmlspecialchars($item['category']); ?>

                                        </span>

                                    </td>


                                    <td>

                                        ₹<?php echo number_format($item['price'], 2); ?>

                                    </td>


                                    <td>

                                        <div class="d-flex align-items-center gap-2">

                                            <a
                                                href="decrease.php?id=<?php echo $item['cart_id']; ?>"
                                                class="btn btn-danger btn-sm"
                                            >
                                                -
                                            </a>


                                            <span class="fw-bold">

                                                <?php echo $item['quantity']; ?>

                                            </span>


                                            <a
                                                href="increase.php?id=<?php echo $item['cart_id']; ?>"
                                                class="btn btn-success btn-sm"
                                            >
                                                +
                                            </a>

                                        </div>

                                    </td>


                                    <td>

                                        ₹<?php echo number_format($subtotal, 2); ?>

                                    </td>


                                    <td>

                                        <a
                                            href="remove.php?id=<?php echo $item['cart_id']; ?>"
                                            class="btn btn-outline-danger btn-sm"
                                            onclick="return confirm('Remove this pizza from cart?')"
                                        >
                                            Remove
                                        </a>

                                    </td>

                                </tr>

                            <?php } ?>

                        </tbody>

                    </table>

                </div>


                <div class="row mt-4">

                    <div class="col-md-6">

                        <a
                            href="menu.php"
                            class="btn btn-secondary"
                        >
                            ← Continue Shopping
                        </a>

                    </div>


                    <div class="col-md-6 text-end">

                        <h3>

                            Grand Total:

                            <span class="text-danger">

                                ₹<?php echo number_format($total, 2); ?>

                            </span>

                        </h3>


                        <a
                            href="checkout.php"
                            class="btn btn-success btn-lg mt-3"
                        >
                            Proceed To Checkout →
                        </a>

                    </div>

                </div>

            </div>

        </div>

    <?php } else { ?>

        <div class="card shadow">

            <div class="card-body text-center p-5">

                <div style="font-size: 80px;">

                    🛒

                </div>

                <h2>Your Cart Is Empty</h2>

                <p class="text-muted">

                    Add some delicious pizzas to your cart.

                </p>

                <a
                    href="menu.php"
                    class="btn btn-danger btn-lg"
                >
                    🍕 Explore Menu
                </a>

            </div>

        </div>

    <?php } ?>

</div>

<?php include "includes/footer.php"; ?>