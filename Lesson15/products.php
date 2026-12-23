<?php

    include_once('config.php');

    if (!isset($_SESSION['username'])) {
        header('Location: login.php');
        exit;
    }

    if(isset($_POST['submit']))
    {
        $title = $_POST['title'];
        $description = $_POST['description'];
        $quantity = $_POST['quantity'];
        $price = $_POST['price'];

        if(empty($title) || empty($description) || empty($quantity) || empty($price))
        {
            echo "You need to fill all the fields.";
            echo "<br><a href='addProduct.php'>Add Product</a>";
        }
        else
        {
            $sql = "SELECT title FROM products WHERE title=:title";
            $checkTitle = $conn->prepare($sql);
            $checkTitle->bindParam(':title', $title);
            $checkTitle->execute();

            if($checkTitle->fetch())
            {
                echo "A product with this title already exists!";
                echo "<br><a href='addProduct.php'>Add Product</a>";
            }
            else
            {
                $sql = "INSERT INTO products(title, description, quantity, price) VALUES (:title, :description, :quantity, :price)";
                $insertSql = $conn->prepare($sql);
                $insertSql->bindParam(':title', $title);
                $insertSql->bindParam(':description', $description);
                $insertSql->bindParam(':quantity', $quantity);
                $insertSql->bindParam(':price', $price);
                $insertSql->execute();

                header('Location: productDashboard.php');
                exit;
            }
        }
    }
?>
