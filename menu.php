<?php

session_start();

include "config/db.php";

$search = isset($_GET['search'])
    ? trim($_GET['search'])
    : "";

$category = isset($_GET['category'])
    ? trim($_GET['category'])
    : "";


/* BUILD QUERY */

$sql = "SELECT * FROM pizzas WHERE 1=1";

$params = [];


/* SEARCH */

if ($search != "") {

    $sql .= " AND
    (
        name LIKE ?
        OR description LIKE ?
    )";

    $params[] = "%" . $search . "%";
    $params[] = "%" . $search . "%";
}


/* CATEGORY FILTER */

if ($category != "") {

    $sql .= " AND category = ?";

    $params[] = $category;
}


$sql .= " ORDER BY id DESC";


$stmt = $pdo->prepare($sql);

$stmt->execute($params);

$pizzas = $stmt->fetchAll();


include "includes/header.php";

include "includes/navbar.php";

?>


<div class="container mt-5">


<div class="text-center mb-4">

<h1>🍕 Our Pizza Menu</h1>

<p class="text-muted">

Find your favourite pizza.

</p>

</div>



<!-- SEARCH AND FILTER -->


<div class="card shadow-sm mb-4">

<div class="card-body">


<form
method="GET"
action="menu.php"
>


<div class="row g-3">


<div class="col-md-6">


<input
type="text"
name="search"
class="form-control"
placeholder="Search pizza..."
value="<?php echo htmlspecialchars($search); ?>"
>


</div>



<div class="col-md-3">


<select
name="category"
class="form-select"
>


<option value="">

All Categories

</option>


<option
value="Veg"
<?php
if ($category == "Veg") {
    echo "selected";
}
?>
>

Veg

</option>


<option
value="Non Veg"
<?php
if ($category == "Non Veg") {
    echo "selected";
}
?>
>

Non Veg

</option>


</select>


</div>



<div class="col-md-3">


<button
type="submit"
class="btn btn-danger w-100"
>

Search

</button>


</div>


</div>


</form>



<?php if ($search != "" || $category != "") { ?>


<div class="mt-3">


<a
href="menu.php"
class="btn btn-secondary btn-sm"
>

Clear Filter

</a>


</div>


<?php } ?>


</div>

</div>



<!-- PIZZA CARDS -->


<div class="row">


<?php if (count($pizzas) > 0) { ?>


<?php foreach ($pizzas as $pizza) { ?>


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


<p>

<span class="badge bg-success">

<?php echo htmlspecialchars($pizza['category']); ?>

</span>

</p>


<h5 class="text-danger">

₹<?php echo number_format($pizza['price'], 2); ?>

</h5>


<div class="mt-auto">


<a
href="pizza.php?id=<?php echo $pizza['id']; ?>"
class="btn btn-primary w-100"
>

View Pizza

</a>


</div>


</div>


</div>


</div>


<?php } ?>


<?php } else { ?>


<div class="col-12">


<div class="alert alert-warning text-center">


<h4>No Pizza Found 🍕</h4>


<p>

Try another search or category.

</p>


<a
href="menu.php"
class="btn btn-dark"
>

Show All Pizzas

</a>


</div>


</div>


<?php } ?>


</div>


</div>


<?php include "includes/footer.php"; ?>