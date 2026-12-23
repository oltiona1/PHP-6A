<?php

    include_once('config.php');

    if(isset($_POST['submit']))
    {
        $username = $_POST['username'];
        $password = $_POST['password'];

        if(empty($username) || empty($password))
        {
            echo "You need to fill all the fields.";
        }
        else
        {
            $sql = "SELECT username FROM users WHERE username=:username";
            $checkUsername = $conn->prepare($sql);
            $checkUsername->bindParam(':username', $username);
            $checkUsername->execute();

            if($checkUsername->fetch())
            {
                echo "Username exists!";
                echo "<br><a href='signup.php'>Sign Up</a>";
            }
            else
            {
                $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

                $sql = "INSERT INTO users(username,password) VALUES (:username, :password)";
                $sqlQuery = $conn->prepare($sql);
                $sqlQuery->bindParam(':username', $username);
                $sqlQuery->bindParam(':password', $hashedPassword);
                $sqlQuery->execute();

                header('Location: login.php');
                exit;
            }
        }
    }
?>