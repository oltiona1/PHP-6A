<?php

include_once('connection.php');

if(!isset($_SESSION['username'])){
    header('Location:login.php');
    exit;
}

if(isset($_GET['id'])){
    $id=$_GET['id'];
    $sql="delete from users where id=:id";
    $sqlQuery=$conn->prepare($sql);
    $sqlQuery->bindParam(':id',$id);
    $sqlQuery->execute();
}

header('Location:dashboard.php');
exit;



?>
