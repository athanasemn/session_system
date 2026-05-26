<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
    <link rel="stylesheet" href="public/style.css">
</head>
<body>

<div class="container">

    <div class="sidebar">

        <h2>Dashboard</h2>

        <a href="index.php?page=logout">Logout</a>

    </div>

    <div class="content">

        <div class="welcome-card">
            <h1>Welcome <?php echo $_SESSION['user']; ?></h1>
            <p>You are successfully logged in.</p>
        </div>

    </div>

</div>

</body>
</html>
