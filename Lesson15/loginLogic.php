<?php

    include_once('config.php');

    if(isset($_POST['submit']))
    {
        $username = $_POST['username'];
        $password = $_POST['password'];

        if(empty($username) || empty($password))
        {
            echo "Fill all the fields!";
        }
        else
        {
            $sql = "SELECT * FROM users WHERE username=:username";
            $sqlQuery = $conn->prepare($sql);
            $sqlQuery->bindParam(':username', $username);
            $sqlQuery->execute();
            $user = $sqlQuery->fetch();

            if($user && password_verify($password, $user['password']))
            {
                session_regenerate_id(true);
                $_SESSION['username'] = $user['username'];
                $_SESSION['id'] = $user['id'];
                header('Location: dashboard.php');
                exit;
            }
            else
            {
                echo "Username or password incorrect!";
                echo "<br><a href='login.php'>Log In</a>";
            }
        }
    }
?>