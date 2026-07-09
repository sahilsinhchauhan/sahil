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
                        ⚠️
                    </div>

                    <h1 class="text-danger">
                        Something Went Wrong
                    </h1>

                    <p class="text-muted">
                        An unexpected error occurred. Please try again.
                    </p>

                    <a
                        href="/pizza_shop/index.php"
                        class="btn btn-danger"
                    >
                        Go To Home
                    </a>

                </div>

            </div>

        </div>

    </div>

</div>

<?php include "includes/footer.php"; ?>