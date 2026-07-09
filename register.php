<?php

session_start();

include "config/db.php";


if (isset($_SESSION['user'])) {

    header("Location: index.php");
    exit;

}


$message = "";


if ($_SERVER["REQUEST_METHOD"] == "POST") {


    $name = trim($_POST['name']);

    $email = trim($_POST['email']);
    $email = filter_var($email, FILTER_SANITIZE_EMAIL);

    $password = $_POST['password'];

    $confirmPassword =
        $_POST['confirm_password'];


    if (
        $name == "" ||
        $email == "" ||
        $password == ""
    ) {


        $message = "Please fill all fields.";
        }elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

    $message = "Please enter a valid email address.";


    } elseif (
        $password != $confirmPassword
    ) {


        $message = "Passwords do not match.";


    } elseif (
        strlen($password) < 6
    ) {


        $message =
            "Password must be at least 6 characters.";


    } else {


        $check = $pdo->prepare("

            SELECT id

            FROM users

            WHERE email = ?

        ");


        $check->execute([$email]);


        if ($check->fetch()) {


            $message =
                "Email address already registered.";


        } else {


            $hashedPassword =
                password_hash(
                    $password,
                    PASSWORD_DEFAULT
                );


            $stmt = $pdo->prepare("

                INSERT INTO users

                (
                    name,
                    email,
                    password,
                    role
                )

                VALUES (?, ?, ?, 'customer')

            ");


            $stmt->execute([

                $name,

                $email,

                $hashedPassword

            ]);


            header("Location: login.php");

            exit;


        }

    }

}


include "includes/header.php";

include "includes/navbar.php";

?>


<div class="container mt-5 mb-5">


<div class="row justify-content-center">


<div class="col-md-6">


<div class="card shadow">


<div class="card-body p-5">


<div class="text-center mb-4">


<div style="font-size:60px;">

🍕

</div>


<h2 class="fw-bold">

Create Account

</h2>


<p class="text-muted">

Join Pizza Shop and start ordering.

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

Full Name

</label>


<input
type="text"
name="name"
class="form-control"
required
>


</div>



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



<div class="mb-3">


<label class="form-label">

Confirm Password

</label>


<input
type="password"
name="confirm_password"
class="form-control"
required
>


</div>



<button
type="submit"
class="btn btn-danger w-100"
>

Create Account

</button>


</form>



<div class="text-center mt-4">


<p>

Already have an account?


<a href="login.php">

Login Here

</a>


</p>


</div>


</div>


</div>


</div>


</div>


</div>


<?php include "includes/footer.php"; ?>