<?php
session_start();
if (!isset($_SESSION["username"])) {
    header("Location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Welcome</title>

    <link rel="stylesheet" 
          href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">

</head>
<body class="bg-light">
<div class="container mt-5">

    <div class="alert alert-primary">
        <h3>Welcome, <?php echo $_SESSION["username"]; ?>!</h3>
    </div>

    <a href="logout.php" class="btn btn-danger">Logout</a>

</div>
</body>
</html>
