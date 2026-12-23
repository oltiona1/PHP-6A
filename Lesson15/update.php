<?php

include_once('config.php');

    if (!isset($_SESSION['username'])) {
        header('Location: login.php');
        exit;
    }


if(isset($_POST['update']))
{
	$id = $_POST['id'];
	$username = $_POST['username'];
	$password = password_hash($_POST['password'], PASSWORD_DEFAULT);

	$sql = "UPDATE users SET username=:username, password=:password WHERE id=:id";
	$prep = $conn->prepare($sql);
	$prep->bindParam(':id', $id);
	$prep->bindParam(':username', $username);
	$prep->bindParam(':password', $password);

	$prep->execute();
    if (isset($_SESSION['id']) && (int)$_SESSION['id'] === (int)$id) {
        $_SESSION['username'] = $username;
    }

	header("Location:dashboard.php");
}


?>
