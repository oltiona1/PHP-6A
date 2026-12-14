<?php


include_once('connection.php');


if(isset($_POST['submit'])){
    $username=$_POST['username'];
    $password=$_POST['password'];

    if(empty($username) ||empty($password)){
        echo "you need to fill all the fields";
    }
    else{
        $sql="select * from users where username=:username";
        $SqlQuery=$conn->prepare($sql);
        $SqlQuery->bindParam('username',$username);
        $SqlQuery->execute();
        $user=$SqlQuery->fetch();


        if($user && password_verify($password,$user['password'])){

            session_regenerate_id(true);
            $_SESSION['username']=$user['username'];
            header('Location:dashboard.php');
            exit;

        }else{
            echo "username or password incorrect";
            echo "<br><a href='login.php'>Log In</a>";

        }
    }
}


?>