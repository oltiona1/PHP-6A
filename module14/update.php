<?php


include_once ('connection.php');

if(!isset($_SESSION['username'])){
    header('Location:login.php');
    exit;
}


if(isset($_POST['update'])){
    $id=$_POST['id'];
    $username=$_POST['username'];
    $password=$_POST['password'];

    $sql="update users set username=:username,password=:password where id=:id";

    $sqlQuery=$conn->prepare($sql);
    $sqlQuery->bindParam(':id',$id);
    $sqlQuery->bindParam(':username',$username);
    $sqlQuery->bindParam(':password',$password);
    $sqlQuery->execute();
    echo "data save successfully";

}

header('Location:dashboard.php');
exit;
?>