<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <title>Document</title>
    <style>
        table,td,th{
            border: 1px solid black;
            border-collapse:collapse ;
        }
        td,th{
            padding: 10px 20px;
        }


    </style>
</head>
<body>
    


<?php

include_once('connection.php');

$sql="select * from users";
$getUsers=$conn->prepare($sql);
$getUsers->execute();
$users=$getUsers->fetchAll();
?>


<h2>Users</h2>

<table>

    <tr>
        <th>ID</th>
        <th>Username</th>
        <th>password</th>

    </tr>

    <?php
    foreach($users as $user){
        echo "<tr>";
        echo "<td>" . $user['id'] . "</td>";
        echo "<td>" . $user['username'] . "</td>";
        echo "<td>" . $user['password'] . "</td>";
        echo "<td><a href='edit.php?id=" . $user['id'] . "'>Edit</a> ";
        echo "<td><a href='delete.php?id=" . $user['id'] ."'onclick='return confirm(\"delete this user ?\")'>Delete</a></td>"; 

       echo "</tr>";
    }

    ?>
</table>

<br>
<a href="index.php">Add User</a>






</body>
</html>