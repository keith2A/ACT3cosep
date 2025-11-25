<?php 
session_start();

require_once "config/Database.php";
require_once "classes/User.php";

$database = new Database();
$db = $database->connect();
$user = new User($db);

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST["email"];
    $password = $_POST["password"];

    $result = $user->login($email, $password);

    if ($result) {
        $_SESSION["user_id"] = $result["id"];
        header("Location: dashboard.php");
        exit;
    } else {
        $message = "Invalid email or password!";
    }
}
$page_title = 'Login';
?>

<?php require_once __DIR__ . '/inc/header.php'; ?>

    <div class="row justify-content-center mt-4">
        <div class="col-md-5">

            <div class="card">
                <div class="card-header text-center">
                    <h4>Login</h4>
                </div>
                <div class="card-body">

                    <?php if ($message): ?>
                        <div class="alert alert-danger"><?= $message ?></div>
                    <?php endif; ?>

                    <form method="POST">
                        <div class="mb-3">
                            <label>Email</label>
                            <input type="email" name="email" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label>Password</label>
                            <input type="password" name="password" class="form-control" required>
                        </div>

                        <button type="submit" class="btn btn-primary w-100">Login</button>
                    </form>

                    <div class="text-center mt-3">
                        <a href="register.php">Create an account</a>
                    </div>

                </div>
            </div>

        </div>
    </div>

<?php require_once __DIR__ . '/inc/footer.php'; ?>
