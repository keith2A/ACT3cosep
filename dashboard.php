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

$message = "";

// Handle profile picture update
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_FILES["new_profile_pic"])) {
    $profile_pic = null;
    if (!empty($_FILES["new_profile_pic"]["name"])) {
        $target_dir = "uploads/";
        $file_name = time() . "_" . basename($_FILES["new_profile_pic"]["name"]);
        $target_file = $target_dir . $file_name;
        $file_type = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));
        $allowed = ["jpg", "jpeg", "png", "gif"];
        if (in_array($file_type, $allowed)) {
            if (move_uploaded_file($_FILES["new_profile_pic"]["tmp_name"], $target_file)) {
                $profile_pic = $file_name;
                if ($user->updateProfilePic($_SESSION["user_id"], $profile_pic)) {
                    $message = "Profile picture updated!";
                } else {
                    $message = "Failed to update profile picture.";
                }
            } else {
                $message = "Failed to upload file.";
            }
        } else {
            $message = "Invalid file type.";
        }
    } else {
        $message = "No file selected.";
    }
}

// Handle username update
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["new_username"])) {
    $new_username = trim($_POST["new_username"]);
    if ($new_username === '') {
        $message = "Username cannot be empty.";
    } elseif (strlen($new_username) > 50) {
        $message = "Username too long (max 50 chars).";
    } else {
        if ($user->updateUsername($_SESSION["user_id"], $new_username)) {
            $message = "Username updated!";
        } else {
            $message = "Username already taken or update failed.";
        }
    }
}

$userData = $user->getUserById($_SESSION["user_id"]);
$page_title = 'Dashboard';
?>

<?php require_once __DIR__ . '/inc/header.php'; ?>

    <div class="app-card mx-auto mt-4" style="max-width: 520px;">
        <div class="app-header mb-3">
            <div>
                <div class="username"><?= htmlspecialchars($userData['username']) ?></div>
                <div class="email"><?= htmlspecialchars($userData['email']) ?></div>
            </div>
            <div>
                <a href="logout.php" class="btn btn-ghost"><i class="bi bi-box-arrow-right"></i></a>
            </div>
        </div>
        <div class="card-body text-center">
            <?php if ($message): ?>
                <div class="alert alert-info mb-3"><?= $message ?></div>
            <?php endif; ?>

            <div class="mb-3">
                <?php if ($userData["profile_pic"]): ?>
                    <img src="uploads/<?= $userData["profile_pic"] ?>" 
                         class="rounded-circle mb-3" 
                         width="150" height="150" 
                         style="object-fit: cover;">
                <?php else: ?>
                    <p>No profile picture</p>
                <?php endif; ?>
            </div>

            <div class="form-section">
                <form method="POST" enctype="multipart/form-data" class="mb-3">
                    <div class="mb-2 text-start">
                        <label for="new_profile_pic" class="form-label">Change Profile Picture</label>
                        <input type="file" name="new_profile_pic" id="new_profile_pic" class="input-ghost">
                    </div>
                    <button type="submit" class="btn btn-secondary w-100">Update Picture</button>
                </form>

                <form method="POST" class="mb-3">
                    <div class="mb-2 text-start">
                        <label for="new_username" class="form-label">Edit Username</label>
                        <input type="text" name="new_username" id="new_username" class="input-ghost" value="<?= htmlspecialchars($userData['username']) ?>">
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Update Username</button>
                </form>
            </div>

            <p><strong>Email:</strong> <?= htmlspecialchars($userData["email"]) ?></p>

            <a href="logout.php" class="btn btn-danger w-100">Logout</a>
        </div>
    </div>

<?php require_once __DIR__ . '/inc/footer.php'; ?>

