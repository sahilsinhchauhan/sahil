<?php

session_start();

include "config/db.php";

include "includes/header.php";
include "includes/navbar.php";

$stmt = $pdo->query("
    SELECT *
    FROM pizzas
    ORDER BY id DESC
    LIMIT 3
");

$featuredPizzas = $stmt->fetchAll();

?>

<section class="hero-section">

    <div class="container">

        <div class="row align-items-center min-vh-75">

            <div class="col-md-7">

                <h1 class="display-3 fw-bold">

                    Fresh Pizza,<br>
                    Delivered Hot 🍕

                </h1>

                <p class="lead text-muted mt-3">

                    Delicious pizzas made with fresh ingredients
                    and delivered directly to your doorstep.

                </p>

                <div class="mt-4">

                    <a
                        href="menu.php"
                        class="btn btn-danger btn-lg me-2"
                    >

                        Explore Menu

                    </a>

                    <?php if (!isset($_SESSION['user'])) { ?>

                        <a
                            href="register.php"
                            class="btn btn-outline-dark btn-lg"
                        >

                            Create Account

                        </a>

                    <?php } ?>

                </div>

            </div>

            <div class="col-md-5 text-center">

                <div class="hero-pizza">

                    🍕

                </div>

            </div>

        </div>

    </div>

</section>


<section class="container mt-5">

    <div class="text-center mb-5">

        <h2 class="fw-bold">

            Why Choose Us?

        </h2>

        <p class="text-muted">

            Pizza happiness, without the complicated bits.

        </p>

    </div>


    <div class="row text-center">

        <div class="col-md-4 mb-4">

            <div class="card shadow h-100">

                <div class="card-body p-4">

                    <div class="feature-icon">

                        🍕

                    </div>

                    <h4>

                        Fresh Pizza

                    </h4>

                    <p class="text-muted">

                        Delicious pizzas prepared using
                        fresh ingredients.

                    </p>

                </div>

            </div>

        </div>


        <div class="col-md-4 mb-4">

            <div class="card shadow h-100">

                <div class="card-body p-4">

                    <div class="feature-icon">

                        🚚

                    </div>

                    <h4>

                        Fast Delivery

                    </h4>

                    <p class="text-muted">

                        Your order prepared and delivered
                        as quickly as possible.

                    </p>

                </div>

            </div>

        </div>


        <div class="col-md-4 mb-4">

            <div class="card shadow h-100">

                <div class="card-body p-4">

                    <div class="feature-icon">

                        ⭐

                    </div>

                    <h4>

                        Great Experience

                    </h4>

                    <p class="text-muted">

                        Simple ordering and easy
                        order management.

                    </p>

                </div>

            </div>

        </div>

    </div>

</section>


<section class="container mt-5 mb-5">

    <div class="d-flex justify-content-between align-items-center mb-4">

        <h2 class="fw-bold">

            Latest Pizzas

        </h2>

        <a
            href="menu.php"
            class="btn btn-outline-danger"
        >

            View All

        </a>

    </div>


    <div class="row">

        <?php foreach ($featuredPizzas as $pizza) { ?>

            <div class="col-md-4 mb-4">

                <div class="card shadow h-100">

                    <img
                        src="images/<?php echo htmlspecialchars($pizza['image']); ?>"
                        class="card-img-top pizza-image"
                        alt="<?php echo htmlspecialchars($pizza['name']); ?>"
                    >

                    <div class="card-body d-flex flex-column">

                        <h4>

                            <?php echo htmlspecialchars($pizza['name']); ?>

                        </h4>

                        <p class="text-muted">

                            <?php echo htmlspecialchars($pizza['description']); ?>

                        </p>

                        <h5 class="text-danger">

                            ₹<?php echo number_format($pizza['price'], 2); ?>

                        </h5>

                        <div class="mt-auto">

                            <a
                                href="pizza.php?id=<?php echo $pizza['id']; ?>"
                                class="btn btn-danger w-100"
                            >

                                View Pizza

                            </a>

                        </div>

                    </div>

                </div>

            </div>

        <?php } ?>

    </div>

</section>

<?php include "includes/footer.php"; ?>