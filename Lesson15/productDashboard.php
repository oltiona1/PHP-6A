<?php

    include_once('config.php');

    if (!isset($_SESSION['username'])) {
        header('Location: login.php');
        exit;
    }

    $getProducts = $conn->prepare("SELECT * FROM products");
    $getProducts->execute();
    $products = $getProducts->fetchAll();

?>

<?php include("header.php"); ?>

<nav class="navbar navbar-dark bg-dark p-3">
    <a class="navbar-brand" href="dashboard.php">Welcome, <?php echo htmlentities($_SESSION['username']); ?></a>
    <a class="text-white" href="logout.php">Sign out</a>
</nav>

<div class="container-fluid">

    <div class="row">

        <div class="col-md-2 bg-light">

            <ul class="nav flex-column">

                <li>
                    <a class="nav-link" href="dashboard.php">Dashboard</a>
                </li>

                <li>
                    <a class="nav-link" href="productDashboard.php">Products</a>
                </li>

                <li>
                    <a class="nav-link" href="addProduct.php">Add Product</a>
                </li>

               

            </ul>

        </div>

        <div class="col-md-10 p-3">

            <h2>Products</h2>

            <table class="table table-bordered">

                <tr>
                    <th>ID</th>
                    <th>Title</th>
                    <th>Description</th>
                    <th>Quantity</th>
                    <th>Price</th>
                    <th>Actions</th>
                </tr>

                <?php foreach ($products as $product) { ?>

                    <tr>

                        <td><?php echo $product['id']; ?></td>

                        <td><?php echo htmlentities($product['title']); ?></td>

                        <td><?php echo htmlentities($product['description']); ?></td>

                        <td><?php echo $product['quantity']; ?></td>

                        <td><?php echo $product['price']; ?> €</td>

                        <td>
                            <a class="btn btn-danger" href="deleteProduct.php?id=<?php echo $product['id']; ?>">Delete</a>

                            <a class="btn btn-primary" href="product.php?id=<?php echo $product['id']; ?>">Update</a>
                        </td>

                    </tr>

                <?php } ?>

            </table>

            <a href="addProduct.php" class="btn btn-success">Add Product</a>

        </div>

    </div>

</div>

<?php include("footer.php"); ?>
