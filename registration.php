<?php
$errors = [];
$success = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $username = trim($_POST["username"]);
    $password = trim($_POST["password"]);

    // Validation: username alphabets only
    if (!preg_match("/^[A-Za-z]+$/", $username)) {
        $errors[] = "Username must contain alphabets only.";
    }

    // Validation: password must contain letters + numbers
    if (!preg_match("/^(?=.*[A-Za-z])(?=.*\d).+$/", $password)) {
        $errors[] = "Password must contain both letters and numbers.";
    }

    // Check duplicate username
    if (file_exists("users.txt")) {
        $users = file("users.txt", FILE_IGNORE_NEW_LINES);
        foreach ($users as $user) {
            list($savedUser, $savedPass) = explode(":", $user);
            if ($savedUser === $username) {
                $errors[] = "Username already exists. Try a different one.";
                break;
            }
        }
    }

    // If no errors → Save to file
    if (empty($errors)) {
        $data = $username . ":" . password_hash($password, PASSWORD_DEFAULT) . PHP_EOL;
        file_put_contents("users.txt", $data, FILE_APPEND);
        $success = "Registration successful. <a href='login.php'>Login here</a>";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Registration</title>

    <!-- Bootstrap CDN -->
    <link rel="stylesheet" 
          href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">

</head>
<body class="bg-light">
<div class="container mt-5 col-4">

    <h3 class="mb-3">Registration Form</h3>

    <?php 
        foreach ($errors as $e) {
            echo "<div class='alert alert-danger'>$e</div>";
        }
        if ($success) {
            echo "<div class='alert alert-success'>$success</div>";
        }
    ?>

    <form method="POST">
        <div class="mb-3">
            <label class="form-label">Username</label>
            <input type="text" name="username" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Password</label>
            <input type="password" name="password" class="form-control" required>
        </div>

        <button class="btn btn-primary w-100">Register</button>
    </form>
</div>
</body>
</html>
