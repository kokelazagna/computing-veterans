<?php
    $pageTitle = "Reset Password";
    $token = $_GET['token'] ?? '';
    $email = $_GET['email'] ?? '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $pageTitle ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://unpkg.com/lucide@latest/" rel="stylesheet">
    <?php include __DIR__ . '/app/includes/head_common.php'; ?>
    <link rel="stylesheet" href="<?= baseUrl('assets/public/css/login.css') ?>">
    <link rel="stylesheet" href="<?= baseUrl('assets/public/css/modal_and_msg.css') ?>">
    <script type="module" src="<?= baseUrl('assets/public/js/user/reset_password.js') ?>"></script>
</head>
<body>
    <a href="<?= baseUrl('login.php') ?>" class="back-button">
        <i class="fa-solid fa-arrow-left"></i>
        Back to Login
    </a>

    <div class="floating-shapes">
        <div class="floating-shape"></div>
        <div class="floating-shape"></div>
        <div class="floating-shape"></div>
        <div class="floating-shape"></div>
    </div>

    <div class="login-container">
        <div class="icon-wrapper">
            <i class="fa-solid fa-key"></i>
        </div>

        <h1>Reset password</h1>
        <p class="subtitle">Create a new password for your account</p>

        <form method="post" id="resetPasswordForm">
            <input type="hidden" name="email" id="resetEmail" value="<?= htmlspecialchars($email, ENT_QUOTES, 'UTF-8') ?>">
            <input type="hidden" name="token" id="resetToken" value="<?= htmlspecialchars($token, ENT_QUOTES, 'UTF-8') ?>">

            <div class="form-group">
                <label for="password">New password</label>
                <input type="password" name="password" id="password" placeholder="Enter new password" minlength="6" required>
            </div>

            <div class="form-group">
                <label for="confirmPassword">Confirm password</label>
                <input type="password" name="confirmPassword" id="confirmPassword" placeholder="Confirm new password" minlength="6" required>
            </div>

            <button type="submit" class="continue-button" id="resetBtn">Update password</button>
        </form>
    </div>
</body>
</html>


