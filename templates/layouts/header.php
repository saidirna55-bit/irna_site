<?php
use App\Auth;
use App\Profile;

$auth = Auth::getInstance();
$currentUser = $auth->getCurrentUser();

// If session user exists, refresh display fields from DB when available
if ($currentUser) {
    try {
        $profileService = Profile::getInstance();
        $dbProfile = $profileService->getUserProfile((int) $currentUser['id']);
        if ($dbProfile) {
            // Update session with latest DB values
            $_SESSION['user']['full_name'] = $dbProfile['full_name'] ?? 'User';
            $_SESSION['user']['profile_photo'] = $dbProfile['profile_photo'] ?? '/irna_site/public/assets/img/default-avatar.svg';
            $_SESSION['user']['role'] = $dbProfile['role']; // Ensure role is updated
            $currentUser = $_SESSION['user']; // Use updated session data
        } else {
            // No DB profile found — ensure defaults
            $currentUser['full_name'] = $currentUser['full_name'] ?? 'User';
            $currentUser['profile_photo'] = $currentUser['profile_photo'] ?? '/irna_site/public/assets/img/default-avatar.svg';
        }
    } catch (\Exception $e) {
        // On error, ensure defaults so UI doesn't break
        $currentUser['full_name'] = $currentUser['full_name'] ?? 'User';
        $currentUser['profile_photo'] = $currentUser['profile_photo'] ?? '/irna_site/public/assets/img/default-avatar.svg';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle ?? 'Irna Site') ?></title>
    <!-- Favicon -->
    <link rel="icon" type="image/svg+xml" href="<?= '/irna_site/public/assets/img/favicon.svg' ?>">
    
    <!-- Bootstrap 4 -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.0/dist/css/bootstrap.min.css">
    <!-- AdminLTE 3.2.0 -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2.0/dist/css/adminlte.min.css">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <!-- Custom Dark Neon Theme -->
    <link rel="stylesheet" href="<?= '/irna_site/public/assets/css/dark-neon.css' ?>">
    <!-- Toastr Notifications -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">
</head>
<body class="layout-fixed sidebar-expand-lg sidebar-mini sidebar-collapse dark-mode">
    <div class="wrapper">
        <!-- Navbar -->
        <nav class="main-header navbar navbar-expand navbar-dark">
            <!-- Left navbar links -->
            <ul class="navbar-nav">
                <li class="nav-item">
                    <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a>
                </li>
                <li class="nav-item">
                    <span class="nav-link">Irna Rental Car</span>
                </li>
            </ul>

            <!-- Right navbar links -->
            <ul class="navbar-nav ml-auto">
                <?php if ($auth->isAdmin()): ?>
                <!-- Notifications Dropdown Menu -->
                <li class="nav-item dropdown">
                    <a class="nav-link" data-toggle="dropdown" href="#">
                        <i class="far fa-bell"></i>
                        <span class="badge badge-warning navbar-badge notification-count">0</span>
                    </a>
                    <div class="dropdown-menu dropdown-menu-right notifications-menu">
                        <span class="dropdown-header">No new messages</span>
                    </div>
                </li>
                <?php endif; ?>
                
                <!-- User Dropdown Menu -->
                <li class="nav-item dropdown user-menu">
                    <a href="#" class="nav-link dropdown-toggle" data-toggle="dropdown">
                        <img src="<?= htmlspecialchars($currentUser['profile_photo'] ?? '/irna_site/public/assets/img/default-avatar.svg') ?>"
                             class="user-image img-circle" alt="User Image">
                        <span class="d-none d-md-inline"><?= htmlspecialchars($currentUser['full_name'] ?? 'User') ?></span>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-right">
                        <li class="user-header">
                       <img src="<?= htmlspecialchars($currentUser['profile_photo'] ?? '/irna_site/public/assets/img/default-avatar.svg') ?>"
                           class="img-circle" alt="User Image">
                            <p>
                                <?= htmlspecialchars($currentUser['full_name'] ?? 'User') ?>
                                <small><?= ucfirst(htmlspecialchars($currentUser['role'] ?? 'member')) ?></small>
                            </p>
                        </li>
                        <li class="user-footer">
                            <a href="/irna_site/public/profile" class="btn btn-default btn-flat">Profile</a>
                            <a href="/irna_site/public/logout" class="btn btn-default btn-flat float-right">Sign out</a>
                        </li>
                    </ul>
                </li>
            </ul>
        </nav>

        <!-- Main Sidebar -->
        <aside class="main-sidebar sidebar-dark elevation-4" data-bs-theme="dark">
            <!-- Brand Logo -->
            <a href="/irna_site/public/" class="brand-link">
                <i class="fas fa-car brand-icon" aria-hidden="true"></i>
                <span class="brand-text font-weight-light">Irna Site</span>
                <span class="brand-short font-weight-light">Irna</span>
            </a>

            <!-- Sidebar -->
            <div class="sidebar">
                <!-- Sidebar Menu -->
                <nav class="mt-2">
                    <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu">
                        <?php if ($auth->isSuperAdmin()): ?>
                        <!-- Superadmin Menu Items -->
                        <li class="nav-item">
                            <a href="/irna_site/public/dashboard/superadmin" class="nav-link">
                                <i class="nav-icon fas fa-tachometer-alt"></i>
                                <p>Dashboard</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="/irna_site/public/users/manage" class="nav-link">
                                <i class="nav-icon fas fa-users-cog"></i>
                                <p>User Management</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="/irna_site/public/chat/admin">
                                <i class="nav-icon fas fa-comments">
                                </i><p>
                                    Chat
                                </p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="/irna_site/public/cars">
                                <i class="nav-icon fas fa-car">
                                </i>
                                <p>
                                    Manage Cars
                                </p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="/irna_site/public/transactions">
                                <i class="nav-icon fas fa-list-alt">
                                </i>
                                <p>
                                    Transactions
                                </p>
                            </a>
                        </li>
                        <?php elseif ($auth->isAdmin()): ?>
                        <!-- Admin Menu Items -->
                        <li class="nav-item">
                            <a href="/irna_site/public/dashboard/admin" class="nav-link">
                                <i class="nav-icon fas fa-tachometer-alt"></i>
                                <p>Dashboard</p>
                            </a>
                        </li>
                        
                        <li class="nav-item">
                            <a class="nav-link" href="/irna_site/public/chat/admin">
                                <i class="nav-icon fas fa-comments">
                                </i><p>
                                    Chat
                                </p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="/irna_site/public/cars">
                                <i class="nav-icon fas fa-car">
                                </i>
                                <p>
                                    Manage Cars
                                </p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="/irna_site/public/transactions">
                                <i class="nav-icon fas fa-list-alt">
                                </i>
                                <p>
                                    Transactions
                                </p>
                            </a>
                        </li>
                        <?php else: ?>
                        <!-- Member Menu Items -->
                        <li class="nav-item">
                            <a href="/irna_site/public/dashboard/member" class="nav-link">
                                <i class="nav-icon fas fa-tachometer-alt"></i>
                                <p>Dashboard</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="/irna_site/public/transactions/history">
                                <i class="nav-icon fas fa-history">
                                </i>
                                <p>
                                    My Transactions
                                </p>
                            </a>
                        </li>
                        <?php endif; ?>
                        
                        <!-- Common Menu Items -->
                        <li class="nav-item">
                            <a href="/irna_site/public/profile" class="nav-link">
                                <i class="nav-icon fas fa-user"></i>
                                <p>My Profile</p>
                            </a>
                        </li>
                    </ul>
                </nav>
            </div>
        </aside>