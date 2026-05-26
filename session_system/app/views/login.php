<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
    <link rel="stylesheet" href="public/style.css">
</head>
<body>

<div class="form-box">

    <h2>Login</h2>

    <?php
    if(isset($error)) {
        echo "<p class='error'>$error</p>";
    }
    ?>

    <form method="POST">

        <input type="email" name="email" placeholder="Email" required>

        <input type="password" name="password" placeholder="Password" required>

        <button type="submit" name="login">Login</button>

    </form>

    <p>
        No account?
        <a href="index.php?page=register">Register</a>
    </p>

</div>

</body>
</html>
