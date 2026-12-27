<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://unpkg.com/lucide@latest/" rel="stylesheet">
    <?php include __DIR__ . '/app/includes/head_common.php'; ?>
    <link rel="stylesheet" href="<?= baseUrl('assets/public/css/login.css') ?>">
    <link rel="stylesheet" href="<?= baseUrl('assets/public/css/modal_and_msg.css') ?>">
    <script type="module" src="<?= baseUrl('assets/public/js/user/login.js') ?>"></script>
</head>
<body>
    <a href="<?= baseUrl() ?>" class="back-button">
        <i class="fa-solid fa-arrow-left"></i>
        Back to Home
    </a>

    <div class="floating-shapes">
        <div class="floating-shape"></div>
        <div class="floating-shape"></div>
        <div class="floating-shape"></div>
        <div class="floating-shape"></div>
    </div>

    <div class="login-container">
        <div class="icon-wrapper">
            <i class="fa-solid fa-user-shield"></i>
        </div>

        <h1>Welcome back</h1>
        <p class="subtitle">Sign in to your admin account</p>

        <form method="post" id="loginForm">
            <div class="form-group">
                <label for="email">Email address</label>
                <input type="email" name="email" id="email" placeholder="your@email.com" required>
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <div class="password-wrapper">
                    <input type="password" name="password" id="password" placeholder="Enter your password" required>
                    <i class="fa-regular fa-eye eye-icon" id="toggle-eye"></i>
                </div>
            </div>

            <button type="submit" class="continue-button" id="loginBtn">Login</button>

            <div class="forgot-password">
                <a href="<?= baseUrl('forgot-password.php') ?>">Forgot your password?</a>
            </div>
        </form>
    </div>
</body>
</html>

