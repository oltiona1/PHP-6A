<?php include("header.php"); ?>

<div class="d-flex justify-content-center align-items-center vh-100 bg-light">

    <form class="w-25" action="register.php" method="post">

        <h1 class="h3 mb-3 fw-normal">Please sign up</h1>

        <label for="inputUsername">Username</label>
        <input type="text" id="inputUsername" class="form-control mb-3" placeholder="Username" name="username" required autofocus>

        <label for="inputPassword">Password</label>
        <input type="password" id="inputPassword" class="form-control mb-3" placeholder="Password" name="password" required>

        <button class="btn btn-lg btn-primary w-100" type="submit" name="submit">Sign up</button>

        <small>Already have account? <a href="login.php">Log In</a></small>

        <p class="mt-5 mb-3 text-muted">Digital School &copy; 2023</p>

    </form>

</div>

<?php include("footer.php"); ?>
