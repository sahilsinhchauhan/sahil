<?php

session_start();

include "config/db.php";
include "includes/header.php";
include "includes/navbar.php";

?>

<div class="container mt-5 mb-5">

    <div class="row justify-content-center">

        <div class="col-md-7">

            <div class="card shadow text-center">

                <div class="card-body p-5">

                    <div style="font-size: 90px;">
                        🍕
                    </div>

                    <h1 class="display-1 fw-bold text-danger">
                        404
                    </h1>

                    <h2>
                        Page Not Found
                    </h2>

                    <p class="text-muted">
                        Sorry, the page you are looking for does not exist.
                    </p>

                    <a
                        href="/pizza_shop/index.php"
                        class="btn btn-danger"
                    >
                        Go To Home
                    </a>

                    <a
                        href="/pizza_shop/menu.php"
                        class="btn btn-outline-dark"
                    >
                        View Menu
                    </a>

                </div>

            </div>

        </div>

    </div>

</div>

<?php include "includes/footer.php"; ?>