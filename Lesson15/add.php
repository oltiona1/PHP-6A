<?php

	include_once('config.php');

    if (!isset($_SESSION['username'])) {
        header('Location: login.php');
        exit;
    }


	if(isset($_POST['submit']))
	{

		$username = $_POST['username'];
		$password = password_hash($_POST['password'], PASSWORD_DEFAULT);


			$sql = "INSERT INTO users(username,password) VALUES (:username, :password)";

			$insertSql = $conn->prepare($sql);

			$insertSql->bindParam(':username', $username);
			$insertSql->bindParam(':password', $password);

			$insertSql->execute();

			echo "The user has been added successfully";

			echo "<br>";

			echo "<a href='dashboard.php'>Dashboard</a>";

	}


?>
