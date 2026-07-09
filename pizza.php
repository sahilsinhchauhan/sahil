<?php

session_start();
include "config/db.php";

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: menu.php");
    exit;
}

$pizzaId = (int) $_GET['id'];

$stmt = $pdo->prepare("SELECT * FROM pizzas WHERE id = ?");
$stmt->execute([$pizzaId]);

$pizza = $stmt->fetch();

if (!$pizza) {
    header("Location: menu.php");
    exit;
}

include "includes/header.php";
include "includes/navbar.php";

?>

<div class="container mt-5 mb-5">

    <div class="row justify-content-center">

        <div class="col-md-10">

            <div class="card shadow">

                <div class="row g-0">

                    <div class="col-md-6">

                        <img
                            src="images/<?php echo htmlspecialchars($pizza['image']); ?>"
                            class="img-fluid w-100 h-100"
                            style="object-fit: cover; min-height: 400px;"
                            alt="<?php echo htmlspecialchars($pizza['name']); ?>"
                        >

                    </div>

                    <div class="col-md-6">

                        <div class="card-body p-5">

                            <span class="badge bg-success mb-3">

                                <?php echo htmlspecialchars($pizza['category']); ?>

                            </span>

                            <h1>

                                <?php echo htmlspecialchars($pizza['name']); ?>

                            </h1>

                            <p class="text-muted mt-3">

                                <?php echo htmlspecialchars($pizza['description']); ?>

                            </p>

                            <h2 class="text-danger mt-4">

                                ₹<?php echo number_format($pizza['price'], 2); ?>

                            </h2>

                            <div class="mt-4">

                                <?php if (isset($_SESSION['user'])) { ?>

                                    <form
                                        action="add_cart.php"
                                        method="POST"
                                    >

                                        <input
                                            type="hidden"
                                            name="pizza_id"
                                            value="<?php echo $pizza['id']; ?>"
                                        >

                                        <button
                                            type="submit"
                                            class="btn btn-danger btn-lg"
                                        >
                                            🛒 Add To Cart
                                        </button>

                                    </form>

                                <?php } else { ?>

                                    <a
                                        href="login.php"
                                        class="btn btn-danger btn-lg"
                                    >
                                        Login To Order
                                    </a>

                                <?php } ?>

                                <a
                                    href="menu.php"
                                    class="btn btn-secondary btn-lg"
                                >
                                    Back To Menu
                                </a>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>

<?php include "includes/footer.php"; ?>