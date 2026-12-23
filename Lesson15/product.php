<?php

    include_once('config.php');

    if (!isset($_SESSION['username'])) {
        header('Location: login.php');
        exit;
    }

    $id = $_GET['id'];

    $sql = "SELECT * FROM products WHERE id=:id";
    $selectProduct = $conn->prepare($sql);
    $selectProduct->bindParam(':id', $id);
    $selectProduct->execute();

    $data = $selectProduct->fetch();

    if(!$data)
    {
        die("Product not found. <a href='productDashboard.php'>Products</a>");
    }

?>

<?php include("header.php"); ?>

<div class="d-flex justify-content-center align-items-center vh-100 bg-light">

    <form class="w-25" action="updateProduct.php" method="post">

        <h1 class="h3 mb-3 fw-normal">Edit Product</h1>

        <input type="hidden" name="id" value="<?php echo $data['id']; ?>">

        <label>Title</label>
        <input type="text" class="form-control mb-3" name="title" value="<?php echo htmlentities($data['title']); ?>" required>

        <label>Description</label>
        <input type="text" class="form-control mb-3" name="description" value="<?php echo htmlentities($data['description']); ?>" required>

        <label>Quantity</label>
        <input type="number" class="form-control mb-3" name="quantity" value="<?php echo $data['quantity']; ?>" required>

        <label>Price</label>
        <input type="number" step="0.01" class="form-control mb-3" name="price" value="<?php echo $data['price']; ?>" required>

        <button class="btn btn-lg btn-primary w-100" type="submit" name="update">Update</button>

        <a href="productDashboard.php">Back to Products</a>

    </form>

</div>

<?php include("footer.php"); ?>
