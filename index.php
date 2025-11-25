<?php
session_start();
$page_title = 'Home';
?>
<?php require_once __DIR__ . '/inc/header.php'; ?>

    <div class="app-card mx-auto mt-4" style="max-width: 760px;">
        <div class="hero">
            <div class="hero-left">
                <div class="hero-title">Welcome to User Management System</div>
                <div class="hero-sub">Manage your account, upload a profile picture and keep your profile up to date — all from a beautiful dashboard.</div>

                <div class="cta-row">
                    <?php if (isset($_SESSION["user_id"])): ?>
                        <a href="dashboard.php" class="btn btn-cta btn-primary"><i class="bi bi-speedometer2 me-2"></i>Dashboard</a>
                        <a href="logout.php" class="btn btn-cta btn-ghost"><i class="bi bi-box-arrow-right me-2"></i>Logout</a>
                    <?php else: ?>
                        <a href="login.php" class="btn btn-cta btn-primary"><i class="bi bi-box-arrow-in-right me-2"></i>Login</a>
                        <a href="register.php" class="btn btn-cta btn-ghost"><i class="bi bi-person-plus me-2"></i>Register</a>
                    <?php endif; ?>
                </div>

                <div class="features">
                    <div class="feature">
                        <i class="bi bi-shield-lock-fill"></i>
                        <p>Secure login with password hashing</p>
                    </div>
                    <div class="feature">
                        <i class="bi bi-image-fill"></i>
                        <p>Profile pictures saved to your account</p>
                    </div>
                    <div class="feature">
                        <i class="bi bi-gear-fill"></i>
                        <p>Simple account settings</p>
                    </div>
                </div>
            </div>

                        <div class="hero-right">
                                <!-- Inline SVG iPhone mockup -->
                                <svg viewBox="0 0 120 240" width="120" height="240" style="max-width:160px;opacity:0.95;display:block;">
                                    <defs>
                                        <radialGradient id="bg" cx="50%" cy="50%" r="80%">
                                            <stop offset="0%" stop-color="#5eead4" stop-opacity="0.12"/>
                                            <stop offset="100%" stop-color="#0f172a" stop-opacity="0.18"/>
                                        </radialGradient>
                                    </defs>
                                    <rect x="8" y="8" width="104" height="224" rx="28" fill="url(#bg)" stroke="#fff" stroke-opacity="0.08" stroke-width="2"/>
                                    <rect x="24" y="32" width="72" height="176" rx="16" fill="#181f2a" stroke="#fff" stroke-opacity="0.08" stroke-width="1"/>
                                    <circle cx="60" cy="20" r="4" fill="#fff" fill-opacity="0.18"/>
                                    <rect x="52" y="220" width="16" height="6" rx="3" fill="#fff" fill-opacity="0.18"/>
                                </svg>
                        </div>
        </div>
    </div>

<?php require_once __DIR__ . '/inc/footer.php'; ?>
               
