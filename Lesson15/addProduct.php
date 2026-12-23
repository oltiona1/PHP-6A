<?php

    include_once('config.php');

    if (!isset($_SESSION['username'])) {
        header('Location: login.php');
        exit;
    }

?>

<?php include("header.php"); ?>

<div class="d-flex justify-content-center align-items-center vh-100 bg-light">

    <form class="w-25" action="products.php" method="post">

        <h1 class="h3 mb-3 fw-normal">Add a Product</h1>

        <label for="inputTitle">Title</label>
        <input type="text" id="inputTitle" class="form-control mb-3" placeholder="Title" name="title" required autofocus>

        <label for="inputDescription">Description</label>
        <input type="text" id="inputDescription" class="form-control mb-3" placeholder="Description" name="description" required>

        <label for="inputQuantity">Quantity</label>
        <input type="number" id="inputQuantity" class="form-control mb-3" placeholder="Quantity" name="quantity" required>

        <label for="inputPrice">Price</label>
        <input type="number" step="0.01" id="inputPrice" class="form-control mb-3" placeholder="Price" name="price" required>

        <button class="btn btn-lg btn-primary w-100" type="submit" name="submit">Add Product</button>

        <a href="productDashboard.php">Back to Products</a>

    </form>

</div>

<?php include("footer.php"); ?>
