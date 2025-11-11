<?php

use App\Router;
use App\Controllers\{
    AuthController,
    ProfileController,
    ChatController,
    DashboardController,
    CarController,
    TransactionController
};

/**
 * @var Router $router
 */

// Guest routes
$router->add('GET', '/', [AuthController::class, 'showLogin'], 'guest');
$router->add('GET', '/register', [AuthController::class, 'showRegister'], 'guest');
$router->add('POST', '/register', [AuthController::class, 'register'], 'guest');
$router->add('GET', '/verify-email', [AuthController::class, 'verifyEmail'], 'guest');
$router->add('POST', '/login', [AuthController::class, 'login'], 'guest');

// Authenticated routes
$router->add('GET', '/logout', [AuthController::class, 'logout'], 'auth');
$router->add('GET', '/profile', [ProfileController::class, 'show'], 'auth');
$router->add('GET', '/profile/edit', [ProfileController::class, 'edit'], 'auth');
$router->add('POST', '/profile/update', [ProfileController::class, 'update'], 'auth');
$router->add('POST', '/profile/update-photo', [ProfileController::class, 'updatePhoto'], 'auth');
$router->add('POST', '/profile/change-password', [ProfileController::class, 'changePassword'], 'auth');

// Dashboard routes
$router->add('GET', '/dashboard/superadmin', [DashboardController::class, 'superadmin'], 'superadmin');
$router->add('GET', '/dashboard/admin', [DashboardController::class, 'admin'], 'admin');
$router->add('GET', '/dashboard/member', [DashboardController::class, 'member'], 'auth');

// Car management routes (admin/superadmin)
$router->add('GET', '/cars', [CarController::class, 'index'], 'admin');
$router->add('GET', '/cars/create', [CarController::class, 'create'], 'admin');
$router->add('POST', '/cars/create', [CarController::class, 'create'], 'admin');
$router->add('GET', '/cars/edit/{id}', [CarController::class, 'edit'], 'admin');
$router->add('POST', '/cars/edit/{id}', [CarController::class, 'edit'], 'admin');
$router->add('POST', '/cars/delete/{id}', [CarController::class, 'delete'], 'admin');

// Transaction routes
$router->add('GET', '/transactions', [TransactionController::class, 'index'], 'admin');
$router->add('POST', '/transactions/verify-payment/{id}', [TransactionController::class, 'verifyPayment'], 'admin');
$router->add('POST', '/transactions/verify-return/{id}', [TransactionController::class, 'verifyReturn'], 'admin');

// Member transaction routes
$router->add('GET', '/transactions/history', [TransactionController::class, 'history'], 'auth');
$router->add('GET', '/transactions/rent/{carId}', [TransactionController::class, 'rent'], 'auth');
$router->add('POST', '/transactions/rent/{carId}', [TransactionController::class, 'rent'], 'auth');
$router->add('GET', '/transactions/payment/{transactionId}', [TransactionController::class, 'payment'], 'auth');
$router->add('POST', '/transactions/payment/{transactionId}', [TransactionController::class, 'payment'], 'auth');

// Chat API routes
$router->add('GET', '/api/chat/messages', [ChatController::class, 'getMessages'], 'auth');
$router->add('POST', '/api/chat/send', [ChatController::class, 'sendMessage'], 'auth');
$router->add('POST', '/api/chat/reply', [ChatController::class, 'replyToMessage'], 'admin');
$router->add('GET', '/api/chat/unread', [ChatController::class, 'getUnreadCount'], 'admin');

// Conversations API for admin
$router->add('GET', '/api/chat/conversations', [ChatController::class, 'getConversations'], 'admin');

// Admin chat interface
$router->add('GET', '/chat/admin', [ChatController::class, 'showAdminChat'], 'admin');

// Notifications API for admin
$router->add('GET', '/api/notifications', [ChatController::class, 'getNotifications'], 'admin');
$router->add('GET', '/api/notifications/count', [ChatController::class, 'getNotificationsCount'], 'admin');

// User management routes (superadmin only)
$router->add('GET', '/users/manage', [AuthController::class, 'manageUsers'], 'superadmin');
$router->add('POST', '/users/change-role', [AuthController::class, 'changeUserRole'], 'superadmin');