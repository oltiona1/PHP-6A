<?php

include_once ('connection.php');
if(!isset($_SESSION['username'])){
    header('Location:login.php');
    exit;
}

$id=$_GET['id'];
$sql="select * from users where id=:id";
$sqlQuery=$conn->prepare($sql);
$sqlQuery->bindParam(':id',$id);
$sqlQuery->execute();
$data=$sqlQuery->fetch();

if(!$data){
    die("User not found . <a href ='dashboard.php'>Dashboard</a>");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>

    <h2>edit users</h2>
<form method="post" action="update.php">
    <input type="hidden" name="id" value="<?=$data['id']?>">
    <input type="text" name="username" value="<?=$data['username']?>">
    <input type="password" name="password" value="<?=$data['password']?>">
   <button type="submit" name="update">update</button>
</form>

 <a href="dashboard.php">Dashboad</a>

</body>
</html>

