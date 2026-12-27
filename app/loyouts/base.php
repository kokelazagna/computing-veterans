<?php
    require_once __DIR__ . '/../middleware/auth.php';
    if (!function_exists('baseUrl')) {
        require_once __DIR__ . '/../config/base_path.php';
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle ?? 'Computing Veterans') ?></title>
    <?php include __DIR__ . '/../includes/head_common.php'; ?>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="preconnect" href="https://cdn.jsdelivr.net" crossorigin>
    <link href="https://cdn.jsdelivr.net/npm/remixicon@4.3.0/fonts/remixicon.css" rel="stylesheet">
    <link rel="stylesheet" href="<?= baseUrl('assets/public/css/modal_and_msg.css') ?>">
    <link rel="stylesheet" href="<?= baseUrl('assets/public/css/base.css') ?>">
    <script type="module" src="<?= baseUrl('assets/public/js/user/base.js') ?>"></script>
    <?php if (!empty($headExtras)) { echo $headExtras; } ?>
</head>
<body>
    <div class="layout">
        <div class="header" role="banner" aria-label="Computing Veterans header">
            <button id="hamburger" class="hamburger" aria-label="Open navigation" title="Open navigation">
                <i class="ri-menu-line" aria-hidden="true"></i>
            </button>
            <div class="brand" aria-label="Computing Veterans home">
                <img src="<?= baseUrl('assets/public/images/pub_images/logo1.png') ?>" alt="Computing Veterans Logo" class="brand-icon">
                <div class="brand-text">Computing Veterans</div>
            </div>
        </div>

        <aside id="sidebar" class="sidebar" aria-label="Main navigation">
            <button id="close-sidebar" class="close-btn" aria-label="Close navigation" title="Close navigation">
                <i class="ri-close-line" aria-hidden="true"></i>
            </button>
            <nav class="nav-scroll" aria-label="Navigation menu sections">
                <div class="nav-section">
                    <div class="nav-header">Menu</div>
                    <ul class="nav-list" role="list">
                        <li>
                            <a class="nav-item <?= ($activeNav ?? '')==='dashboard' ? 'active' : '' ?>" href="<?= baseUrl('view/dashboard') ?>" aria-label="Dashboard">
                                <span class="icon" aria-hidden="true"><i class="ri-dashboard-line"></i></span>
                                <span>Dashboard</span>
                            </a>
                        </li>
                    </ul>
                </div>

                <div class="nav-section">
                    <div class="nav-header">Management</div>
                    <ul class="nav-list" role="list">
                        <li>
                            <a class="nav-item <?= ($activeNav ?? '')==='manageService' ? 'active' : '' ?>" href="<?= baseUrl('view/manageService') ?>" aria-label="manage service">
                                <span class="icon" aria-hidden="true"><i class="ri-book-open-line"></i></span>
                                <span>Manage Service</span>
                            </a>
                        </li>
                        <li>
                            <a class="nav-item <?= ($activeNav ?? '')==='manageProduct' ? 'active' : '' ?>" href="<?= baseUrl('view/manageProduct') ?>" aria-label="manage product">
                                <span class="icon" aria-hidden="true"><i class="ri-box-3-line"></i></span>
                                <span>Manage Product</span>
                            </a>
                        </li>
                        <li>
                            <a class="nav-item <?= ($activeNav ?? '')==='manageCategory' ? 'active' : '' ?>" href="<?= baseUrl('view/manageCategory') ?>" aria-label="manage category">
                                <span class="icon" aria-hidden="true"><i class="ri-price-tag-3-line"></i></span>
                                <span>Product Category</span>
                            </a>
                        </li>
                        <li>
                            <a class="nav-item <?= ($activeNav ?? '')==='manageNews' ? 'active' : '' ?>" href="<?= baseUrl('view/manageNews') ?>" aria-label="manage news">
                                <span class="icon" aria-hidden="true"><i class="ri-newspaper-line"></i></span>
                                <span>Manage News</span>
                            </a>
                        </li>
                        <li>
                            <a class="nav-item <?= ($activeNav ?? '')==='manageNewsCategory' ? 'active' : '' ?>" href="<?= baseUrl('view/manageNewsCategory') ?>" aria-label="manage news category">
                                <span class="icon" aria-hidden="true"><i class="ri-price-tag-3-line"></i></span>
                                <span>News Category</span>
                            </a>
                        </li>
                        <li>
                            <a class="nav-item <?= ($activeNav ?? '')==='manageCsr' ? 'active' : '' ?>" href="<?= baseUrl('view/manageCsr') ?>" aria-label="manage csr">
                                <span class="icon" aria-hidden="true"><i class="ri-hand-heart-line"></i></span>
                                <span>Manage CSR</span>
                            </a>
                        </li>
                        <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
                        <li>
                            <a class="nav-item <?= ($activeNav ?? '')==='manageUser' ? 'active' : '' ?>" href="<?= baseUrl('view/manageUser') ?>" aria-label="manage user">
                                <span class="icon" aria-hidden="true"><i class="ri-user-line"></i></span>
                                <span>Manage Users</span>
                            </a>
                        </li>
                        <?php endif; ?>
                        <!-- <li>
                            <a class="nav-item <?= ($activeNav ?? '')==='addService' ? 'active' : '' ?>" href="<?= baseUrl('view/addService') ?>" aria-label="add service">
                                <span class="icon" aria-hidden="true"><i class="ri-bookmark-2-line"></i></span>
                                <span>Add Service</span>
                            </a>
                        </li> -->
                    </ul>
                </div>

                <!-- <div class="nav-section">
                    <div class="nav-header">OPERATIONS</div>
                    <ul class="nav-list" role="list">
                        <li>
                            <a class="nav-item <?= ($activeNav ?? '')==='operations' ? 'active' : '' ?>" href="/ILMS/view/borrows" aria-label="Borrow & Returns">
                                <span class="icon" aria-hidden="true"><i class="ri-exchange-funds-line"></i></span>
                                <span>Borrow & Returns</span>
                            </a>
                        </li>
                        <li>
                            <a class="nav-item <?= ($activeNav ?? '')==='approvals' ? 'active' : '' ?>" href="/ILMS/view/pendingApprovals" aria-label="Pending Approvals">
                                <span class="icon" aria-hidden="true"><i class="ri-time-line"></i></span>
                                <span>Pending Approvals</span>
                            </a>
                        </li>
                        <li>
                            <a class="nav-item <?= ($activeNav ?? '')==='reservations' ? 'active' : '' ?>" href="/ILMS/view/reservations" aria-label="Reservations">
                                <span class="icon" aria-hidden="true"><i class="ri-calendar-check-line"></i></span>
                                <span>Reservations</span>
                            </a>
                        </li>
                    </ul>
                </div>

                <div class="nav-section">
                    <div class="nav-header">MANAGEMENT</div>
                    <ul class="nav-list" role="list">
                        <li>
                            <a class="nav-item <?= ($activeNav ?? '')==='members' ? 'active' : '' ?>" href="/ILMS/view/manage_users" aria-label="Members">
                                <span class="icon" aria-hidden="true"><i class="ri-team-line"></i></span>
                                <span>Members</span>
                            </a>
                        </li>
                        <li>
                            <a class="nav-item <?= ($activeNav ?? '')==='categories' ? 'active' : '' ?>" href="/ILMS/view/manage_categories" aria-label="Categories">
                                <span class="icon" aria-hidden="true"><i class="ri-price-tag-3-line"></i></span>
                                <span>Categories</span>
                            </a>
                        </li>
                        <li>
                            <a class="nav-item <?= ($activeNav ?? '')==='publishers' ? 'active' : '' ?>" href="/ILMS/view/manage_publishers" aria-label="Publishers">
                                <span class="icon" aria-hidden="true"><i class="ri-building-line"></i></span>
                                <span>Publishers</span>
                            </a>
                        </li>
                        <li>
                            <a class="nav-item <?= ($activeNav ?? '')==='libraries' ? 'active' : '' ?>" href="/ILMS/view/manage_libraries" aria-label="Libraries">
                                <span class="icon" aria-hidden="true"><i class="ri-building-line"></i></span>
                                <span>Libraries</span>
                            </a>
                        </li>
                        <li>
                            <a class="nav-item <?= ($activeNav ?? '')==='fines' ? 'active' : '' ?>" href="#" aria-label="Fines">
                                <span class="icon" aria-hidden="true"><i class="ri-currency-line"></i></span>
                                <span>Fines</span>
                            </a>
                        </li>
                    </ul>
                </div>

                <div class="nav-section">
                    <div class="nav-header">SYSTEM</div>
                    <ul class="nav-list" role="list">
                        <li>
                            <a class="nav-item <?= ($activeNav ?? '')==='analytics' ? 'active' : '' ?>" href="#" aria-label="Analytics">
                                <span class="icon" aria-hidden="true"><i class="ri-bar-chart-2-line"></i></span>
                                <span>Analytics</span>
                            </a>
                        </li>
                        <li>
                            <a class="nav-item <?= ($activeNav ?? '')==='activity' ? 'active' : '' ?>" href="/ILMS/view/manage_activity" aria-label="Activity Log">
                                <span class="icon" aria-hidden="true"><i class="ri-history-line"></i></span>
                                <span>Activity Log</span>
                            </a>
                        </li>
                        <li>
                            <a class="nav-item <?= ($activeNav ?? '')==='settings' ? 'active' : '' ?>" href="/ILMS/settings" aria-label="Settings">
                                <span class="icon" aria-hidden="true"><i class="ri-settings-3-line"></i></span>
                                <span>Settings</span>
                            </a>
                        </li>
                    </ul>
                </div> -->
            </nav>

            <div class="user-profile" aria-label="User account information">
                <?php
                    $currentUser = getCurrentUser();
                ?>
                <div class="user-row" id="openUserDropdown">
                    <div class="avatar" aria-hidden="true">
                    <?= strtoupper(substr($currentUser['fName'] ?? '', 0, 1) . substr($currentUser['lName'] ?? '', 0, 1)) ?></div>
                    <div class="user-info">
                        <div class="name"><?= htmlspecialchars(trim(($currentUser['lName'] ?? ''))) ?></div>
                        <div class="role"><?= htmlspecialchars(ucfirst($currentUser['role'] ?? 'User')) ?></div>
                    </div>
                    <div class="dropdown-arrow">▼</div>
                </div>
                <div class="user-dropdown" id="userDropdown">
                    <a href="#"  class="dropdown-item" id="accOpenModal">
                        <i class="ri-user-line"></i>
                        <span>Account</span>
                    </a>
                    <a href="<?= baseUrl('logout.php') ?>" class="dropdown-item" style="color: red;">
                        <i class="ri-logout-box-line" style="color: red;"></i>
                        <span>Logout</span>
                    </a>
                </div>
            </div>
        </aside>

    

        <div class="formPcont modal-form" id="accModalForm"> 
            <div class="formCont" >
                <button class="close-btn" id="closeIcon" >&times;</button>
                
                <aside>
                    <h3>Account</h3>
                    <ul>
                        <li><a href="#" class="tab-link active" data-tab="profile">Profile</a></li>
                        <li><a href="#" class="tab-link" data-tab="password">Change Password</a></li>
                    </ul>
                </aside>

                <main>
                    <div id="profile" class="tab-content active">
                        <h2>Profile Information</h2>
                        <form method="POST" id="profileForm">
                            <div class="inputArea">
                                <label for="fname">First Name</label>
                                <input type="text" name="first_name" value="<?=htmlspecialchars($currentUser['fName'])?>" placeholder="Enter your first name" required>
                            </div>
                            <div class="inputArea">
                                <label for="lname">Last Name</label>
                                <input type="text" name="last_name" value="<?=htmlspecialchars($currentUser['lName'])?>" placeholder="Enter your last name" required>
                            </div>
                            <div class="inputArea">
                                <label for="email">Email</label>
                                <input type="email" name="email" value="<?=htmlspecialchars($currentUser['email'])?>" placeholder="your.email@example.com" required>
                            </div>
                            <div class="inputArea">
                                <label for="phone">Phone</label>
                                <input type="tel" name="phone" value="<?=htmlspecialchars($currentUser['phone'])?>" placeholder="+1 (555) 000-0000" required>
                            </div>
                            <div class="actionBtn">
                                <button type="button" id="cancelProfile">Cancel</button>
                                <button type="submit" id="saveProfile">Save Changes</button>
                            </div>
                        </form>
                    </div>

                    <div id="password" class="tab-content">
                        <h2>Change Password</h2>
                        <form method="post" id="changePwdForm">
                            <div class="inputArea full-width">
                                <label for="current-password">Current Password</label>
                                <input type="password" id="current-password" name="oldPassword" placeholder="Enter current password" required>
                                <!-- <i class="fa-regular fa-eye eye-icon" id="toggle-eye"></i> -->
                            </div>
                            <div class="inputArea full-width">
                                <label for="new-password">New Password</label>
                                <input type="password" id="new-password" name="newPassword" placeholder="Enter new password" required minlength="6">
                                <!-- <i class="fa-regular fa-eye eye-icon" id="toggle-eye"></i> -->
                            </div>
                            <div class="inputArea full-width">
                                <label for="confirm-password">Confirm Password</label>
                                <input type="password" id="confirm-password" name="confirmNewPassword" placeholder="Confirm new password" required minlength="6">
                                <!-- <i class="fa-regular fa-eye eye-icon" id="toggle-eye"></i> -->
                            </div>
                            <div class="actionBtn">
                                <button type="button" id="cancelPwd">Cancel</button>
                                <button type="submit" id="savePwd">Update Password</button>
                            </div>
                        </form>
                    </div>
                </main>
            </div>
        </div>


        <div id="backdrop" class="backdrop" aria-hidden="true"></div>

        <main class="main" aria-labelledby="page-title">
            <?= $content ?? '' ?>
        </main>
    </div>
</body>
</html>


