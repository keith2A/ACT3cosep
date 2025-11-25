<?php
session_start();
if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}
require_once "config/Database.php";
require_once "classes/User.php";

$database = new Database();
$db = $database->connect();
$user = new User($db);

$userData = $user->getUserById($_SESSION["user_id"]);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="card mx-auto" style="max-width: 500px;">

        <div class="card-header text-center">
            <h3>Hello, <?= htmlspecialchars($userData['username']) ?>!</h3>
        </div>

        <div class="card-body text-center">

            <?php if ($userData["profile_pic"]): ?>
                <img src="uploads/<?= $userData["profile_pic"] ?>" 
                     class="rounded-circle mb-3" 
                     width="150" height="150" 
                     style="object-fit: cover;">
            <?php else: ?>
                <p>No profile picture</p>
            <?php endif; ?>

            <p><strong>Email:</strong> <?= htmlspecialchars($userData["email"]) ?></p>

            <a href="logout.php" class="btn btn-danger w-100">Logout</a>

        </div>
    </div>
</div>

</body>
</html>
