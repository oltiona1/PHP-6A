<?php

    include_once('config.php');

    if (!isset($_SESSION['username'])) {
        header('Location: login.php');
        exit;
    }

    if(isset($_GET['id']))
    {
        $id = $_GET['id'];

        $sql = "DELETE FROM products WHERE id=:id";
        $deleteProduct = $conn->prepare($sql);
        $deleteProduct->bindParam(':id', $id);
        $deleteProduct->execute();
    }

    header('Location: productDashboard.php');
    exit;
?>
