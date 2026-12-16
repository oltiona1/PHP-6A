
<?php

include_once('connection.php');


if(!isset($_SESSION['username'])){
    header('Location:login.php');
    exit;
}


$sql="select * from users";
$getUsers=$conn->prepare($sql);
$getUsers->execute();
$users=$getUsers->fetchAll();
?>

<?php include('header.php');?>

<nav class="navbar navbar-dark bg-dark p-3">
    <a href="dashboard.php" class="navbar-brand">Welcome, <?php $_SESSION['username']; ?></a>
    <a href="logout.php" class="text-white">LOGOUT</a>

</nav>

<div class="container-fluid">
    <div class="row">
        <div class="col-md-2 bg-light">

        <ul class="nav flex-column">
            <li>
                <a href="dashboard.php" class="nav-link">Dashboard</a>
            </li>

        </ul>
        </div>


    </div>






</div>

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