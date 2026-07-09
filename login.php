<?php

session_start();

include "config/db.php";


if (isset($_SESSION['user'])) {

    header("Location: index.php");
    exit;

}


$message = "";


if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = trim($_POST['email']);

    $password = $_POST['password'];


    $stmt = $pdo->prepare("

        SELECT *

        FROM users

        WHERE email = ?

        AND role = 'customer'

        LIMIT 1

    ");


    $stmt->execute([$email]);


    $user = $stmt->fetch();


    if ($user) {


        if (password_verify(
            $password,
            $user['password']
        )) {


            $_SESSION['user'] = [

                "id" => $user['id'],

                "name" => $user['name'],

                "email" => $user['email']

            ];


            header("Location: index.php");

            exit;


        } else {


            $message = "Incorrect password.";


        }


    } else {


        $message = "Customer account not found.";


    }

}


include "includes/header.php";

include "includes/navbar.php";

?>


<div class="container mt-5 mb-5">


<div class="row justify-content-center">


<div class="col-md-5">


<div class="card shadow">


<div class="card-body p-5">


<div class="text-center mb-4">


<div style="font-size:60px;">

🍕

</div>


<h2 class="fw-bold">

User Login

</h2>


<p class="text-muted">

Login to order your favourite pizza.

</p>


</div>



<?php if ($message != "") { ?>


<div class="alert alert-danger">

<?php echo htmlspecialchars($message); ?>

</div>


<?php } ?>



<form method="POST">


<div class="mb-3">


<label class="form-label">

Email Address

</label>


<input
type="email"
name="email"
class="form-control"
required
>


</div>



<div class="mb-3">


<label class="form-label">

Password

</label>


<input
type="password"
name="password"
class="form-control"
required
>


</div>



<button
type="submit"
class="btn btn-danger w-100"
>

Login

</button>


</form>



<div class="text-center mt-4">


<p>

Don't have an account?


<a href="register.php">

Register Here

</a>


</p>


</div>


</div>


</div>


</div>


</div>


</div>


<?php include "includes/footer.php"; ?>