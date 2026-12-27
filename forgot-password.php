<?php
    $pageTitle = "Forgot Password";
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
    <script type="module" src="<?= baseUrl('assets/public/js/user/forgot_password.js') ?>"></script>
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
            <i class="fa-solid fa-envelope-open-text"></i>
        </div>

        <h1>Forgot password</h1>
        <p class="subtitle">Enter your email to receive reset instructions</p>

        <form method="post" id="forgotPasswordForm">
            <div class="form-group">
                <label for="email">Email address</label>
                <input type="email" name="email" id="email" placeholder="your@email.com" required>
            </div>

            <button type="submit" class="continue-button" id="forgotBtn">Send reset link</button>
        </form>
    </div>
</body>
</html>


