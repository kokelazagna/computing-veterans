<?php 
require_once __DIR__ . '/../middleware/auth.php';

if (!function_exists('baseUrl')) {
    require_once __DIR__ . '/../config/base_path.php';
}

$userId = $_GET['id'] ?? '';
$activeNav = 'addUser';
$userJsUrl = baseUrl('assets/public/js/user/user.js') . '?v=' . time();
$headExtras = <<<HTML
<script src="https://unpkg.com/lucide@latest"></script>
<script type="module" src="$userJsUrl"></script>
<style> 
.page-container {
    max-width: 1000px;
    margin: 0 auto;
}

.user-header {
    margin-bottom: 20px;
    background-color: #667eea;
    padding: 20px;
    border-radius: 12px;
}

.back-button {
    background: rgba(255, 255, 255, 0.2);
    color: white;
    border: none;
    padding: 8px 16px;
    border-radius: 6px;
    font-size: 14px;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    gap: 6px;
    margin-bottom: 15px;
    transition: background 0.3s;
}

.back-button:hover {
    background: rgba(255, 255, 255, 0.3);
}

.page-title {
    color: white;
    font-size: 24px;
    font-weight: 600;
    display: flex;
    align-items: center;
    gap: 10px;
}

.form-container {
    background: white;
    border-radius: 12px;
}

.form-subtitle {
    color: #666;
    font-size: 14px;
    margin-bottom: 25px;
}

.section-card {
    background: #fafafa;
    border: 1px solid #e5e5e5;
    border-radius: 8px;
    padding: 24px;
    margin-bottom: 20px;
}

.section-title {
    font-size: 16px;
    font-weight: 600;
    color: #333;
    margin-bottom: 20px;
    display: flex;
    align-items: center;
    gap: 8px;
}

.form-group {
    margin-bottom: 20px;
}

.form-group label {
    display: block;
    font-size: 14px;
    font-weight: 500;
    color: #333;
    margin-bottom: 8px;
}

.form-group input,
.form-group select {
    width: 100%;
    padding: 10px 14px;
    border: 1px solid #ddd;
    border-radius: 6px;
    font-size: 14px;
    font-family: inherit;
    background: white;
    transition: all 0.3s;
}

.form-group input:focus,
.form-group select:focus {
    outline: none;
    border-color: #667eea;
    box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
}

.grid-2 {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 15px;
}

.form-actions {
    display: flex;
    justify-content: flex-end;
    margin-top: 30px;
    padding-top: 20px;
    border-top: 1px solid #e5e5e5;
}

.btn-save {
    background: #667eea;
    color: white;
    border: none;
    padding: 12px 28px;
    border-radius: 8px;
    font-size: 15px;
    font-weight: 600;
    cursor: pointer;
}

.password-note {
    font-size: 12px;
    color: #666;
    margin-top: 4px;
}

@media (max-width: 768px) {
    .grid-2 {
        grid-template-columns: 1fr;
    }
}
</style>
HTML;

ob_start();
?>
<section class="user-form-sec">
    <div class="page-container">
        <div class="user-header">
            <button type="button" class="back-button" onclick="window.location.href='<?= baseUrl('view/manageUser') ?>'">
                <i data-lucide="arrow-left"></i>
                Back to Users
            </button>
            <h1 class="page-title">
                <i data-lucide="user-plus"></i>
                <?= $userId ? 'Edit User' : 'Add New User'; ?>
            </h1>
        </div>

        <div class="form-container">
            <p class="form-subtitle">Fill in the user details to <?= $userId ? 'update' : 'create' ?> a user account</p>

            <form id="userForm">
                <input type="hidden" name="userId" id="user_id" value="<?= htmlspecialchars($userId); ?>">

                <!-- Basic Info -->
                <div class="section-card">
                    <h2 class="section-title">
                        <i data-lucide="info"></i>
                        Basic Information
                    </h2>
                    
                    <div class="grid-2">
                        <div class="form-group">
                            <label for="firstName">First Name *</label>
                            <input type="text" id="firstName" name="first_name" placeholder="Enter first name" required>
                        </div>

                        <div class="form-group">
                            <label for="lastName">Last Name *</label>
                            <input type="text" id="lastName" name="last_name" placeholder="Enter last name" required>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="email">Email Address *</label>
                        <input type="email" id="email" name="email" placeholder="user@example.com" required>
                    </div>

                    <div class="form-group">
                        <label for="phone">Phone Number</label>
                        <input type="tel" id="phone" name="phone" placeholder="+250 7XX XXX XXX">
                        <small style="color: #999; font-size: 12px;">Rwandan phone number format</small>
                    </div>

                    <div class="grid-2">
                        <div class="form-group">
                            <label for="role">Role *</label>
                            <select id="role" name="role" required>
                                <option value="">Select Role</option>
                                <option value="admin">Admin</option>
                                <!-- <option value="user">User</option> -->
                                <option value="moderator">Moderator</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="status">Status *</label>
                            <select id="status" name="status" required>
                                <option value="active">Active</option>
                                <option value="inactive">Inactive</option>
                            </select>
                        </div>
                    </div>

                    <?php if (!$userId): ?>
                    <div class="form-group">
                        <label for="password">Password</label>
                        <input type="password" id="password" name="password" placeholder="Leave empty for default (123456)">
                        <div class="password-note">If left empty, default password will be set to: 123456</div>
                    </div>
                    <?php endif; ?>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn-save">
                        <i data-lucide="save"></i>
                        <?= $userId ? 'Update User' : 'Save User'; ?>
                    </button>
                </div>
            </form>
        </div>
    </div>
</section>

<script>
    if (typeof lucide !== 'undefined') {
        lucide.createIcons();
    }
</script>

<?php
$content = ob_get_clean();
require_once __DIR__ . '/../loyouts/base.php';
?>

