<?php

    include_once('config.php');

    if (!isset($_SESSION['username'])) {
        header('Location: login.php');
        exit;
    }

    $getUsers = $conn->prepare("SELECT * FROM users");
    $getUsers->execute();
    $users = $getUsers->fetchAll();

?>

<?php include("header.php"); ?>

<nav class="navbar navbar-dark bg-dark p-3">
    <a class="navbar-brand" href="dashboard.php">Welcome, <?php echo htmlentities($_SESSION['username']); ?></a>
    <a class="text-white" href="logout.php">Sign out</a>
</nav>

<div class="container-fluid">

    <div class="row">

        <div class="col-md-2 bg-light">

            <ul class="nav flex-column">

                <li>
                    <a class="nav-link" href="dashboard.php">Dashboard</a>
                </li>

                <li>
                    <a class="nav-link" href="index.php">Add User</a>
                </li>

                <li>
                    <a class="nav-link" href="productDashboard.php">Products</a>
                </li>


            </ul>

        </div>

        <div class="col-md-10 p-3">

            <h2>Users</h2>

            <table class="table table-bordered">

                <tr>
                    <th>ID</th>
                    <th>Username</th>
                    <th>Update</th>
                </tr>

                <?php foreach ($users as $user) { ?>

                    <tr>

                        <td><?php echo $user['id']; ?></td>

                        <td><?php echo $user['username']; ?></td>

                        <td>
                            <a class="btn btn-danger" href="delete.php?id=<?php echo $user['id']; ?>">Delete</a>

                            <a class="btn btn-primary" href="edit.php?id=<?php echo $user['id']; ?>">Update</a>
                        </td>

                    </tr>

                <?php } ?>

            </table>

            <a href="index.php" class="btn btn-success">Add User</a>

        </div>

    </div>

</div>

<?php include("footer.php"); ?>
