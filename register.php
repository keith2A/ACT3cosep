<?php
session_start();

require_once "config/Database.php";
require_once "classes/User.php";
$database = new Database();
$db = $database->connect();
$user = new User($db);

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST["username"];
    $email = $_POST["email"];
    $password = $_POST["password"];

    // Validate image upload
    $profile_pic = null;

    if (!empty($_FILES["profile_pic"]["name"])) {
        $target_dir = "uploads/";
        $file_name = time() . "_" . basename($_FILES["profile_pic"]["name"]);
        $target_file = $target_dir . $file_name;

        $file_type = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));
        $allowed = ["jpg", "jpeg", "png", "gif"];

        if (in_array($file_type, $allowed)) {
            if (move_uploaded_file($_FILES["profile_pic"]["tmp_name"], $target_file)) {
                $profile_pic = $file_name;
            }
        }
    }

    if ($user->register($username, $email, $password, $profile_pic)) {
        $message = "Registration successful! <a href='login.php'>Login here</a>";
    } else {
        $message = "Error: Email or username already exists.";
    }
}
$page_title = 'Register';
?>

<?php require_once __DIR__ . '/inc/header.php'; ?>

    <div class="row justify-content-center mt-4">
        <div class="col-md-5">

            <div class="card">
                <div class="card-header text-center">
                    <h4>Create Account</h4>
                </div>
                <div class="card-body">

                    <?php if ($message): ?>
                        <div class="alert alert-info"><?= $message ?></div>
                    <?php endif; ?>

                    <form method="POST" enctype="multipart/form-data">

                        <div class="mb-3">
                            <label>Username</label>
                            <input type="text" name="username" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label>Email</label>
                            <input type="email" name="email" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label>Password</label>
                            <input type="password" name="password" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label>Profile Picture</label><br>
                            <input type="file" name="profile_pic" class="form-control">
                        </div>

                        <button type="submit" class="btn btn-success w-100">Register</button>
                    </form>

                    <div class="text-center mt-3">
                        <a href="login.php">Already have an account? Login</a>
                    </div>

                </div>
            </div>

        </div>
    </div>

<?php require_once __DIR__ . '/inc/footer.php'; ?>
                </div>
