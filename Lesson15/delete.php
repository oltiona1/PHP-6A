<?php 

include_once("config.php");

    if (!isset($_SESSION['username'])) {
        header('Location: login.php');
        exit;
    }


$id = $_GET['id'];

$sql = "DELETE FROM users WHERE id=:id";

$getUsers = $conn->prepare($sql);

$getUsers->bindParam(':id', $id);

$getUsers->execute();

header('Location:dashboard.php');

	
?>
