<?php


include_once('connection.php');


if(isset($_POST['submit'])){
    $username=$_POST['username'];
    $password=$_POST['password'];

    if(empty($username) ||empty($password)){
        echo "you need to fill all the fields";
    }
    else{

        $sql="select username from users where username=:username";
        $checkUsername=$conn->prepare($sql);
        $checkUsername->bindParam('username',$username);
        $checkUsername->execute();

        if($checkUsername->fetch()){
            echo "Username exists";
            echo "<a href='login.php'>Login</a>";
        }
        else{

            $hashedpassword=password_hash($password,PASSWORD_DEFAULT);

            $sql="insert into users(username,password) values(:username,:password)";
            $SqlQuery=$conn->prepare($sql);
            $SqlQuery->bindParam('username',$username);
            $SqlQuery->bindParam('password',$hashedpassword);
            $SqlQuery->execute();

            header('Location:login.php');
            exit;

        }
    }
}

?>