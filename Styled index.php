<?php
session_start();
?>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<!DOCTYPE html>
<html>
<head>
    <title>User System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5 text-center">
    <h2 class="mb-4">Welcome to the User Management System</h2>

    <div class="card mx-auto" style="max-width: 400px;">
        <div class="card-body">
            <?php if (isset($_SESSION["user_id"])): ?>
                <p>You are already logged in.</p>
                <a href="dashboard.php" class="btn btn-primary w-100 mb-2">Go to Dashboard</a>
                <a href="logout.php" class="btn btn-danger w-100">Logout</a>
            <?php else: ?>
                <p>Please choose an option:</p>
                <a href="login.php" class="btn btn-primary w-100 mb-2">Login</a>
                <a href="register.php" class="btn btn-success w-100">Register</a>
            <?php endif; ?>
        </div>
    </div>
</div>

</body>
</html>
