<?php

namespace App\Controllers;

use App\Auth;
use App\Config;

class AuthController {
    private Auth $auth;

    public function __construct() {
        $this->auth = Auth::getInstance();
    }

    public function showLogin(): void {
        require dirname(__DIR__, 2) . '/templates/auth/login.php';
    }

    public function showRegister(): void {
        require dirname(__DIR__, 2) . '/templates/auth/register.php';
    }

    public function register(): void {
        error_log("Register method called");
        error_log("Request Method: " . $_SERVER['REQUEST_METHOD']);
        
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            error_log("Method not allowed: " . $_SERVER['REQUEST_METHOD']);
            http_response_code(405);
            echo json_encode(['success' => false, 'message' => 'Method not allowed']);
            return;
        }

        error_log("POST data: " . print_r($_POST, true));
        
        $data = [
            'email' => $_POST['email'] ?? '',
            'password' => $_POST['password'] ?? '',
            'full_name' => $_POST['full_name'] ?? '',
            'phone_number' => $_POST['phone_number'] ?? null,
            'address' => $_POST['address'] ?? null
        ];

        $result = $this->auth->register($data);
        
        if ($result['success']) {
            header('Location: /irna_site/public/?message=' . urlencode($result['message']));
        } else {
            header('Location: /irna_site/public/register?error=' . urlencode($result['message']));
        }
        exit;
    }

    public function login(): void {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            echo json_encode(['success' => false, 'message' => 'Method not allowed']);
            return;
        }

        $email = $_POST['email'] ?? '';
        $password = $_POST['password'] ?? '';

        $result = $this->auth->login($email, $password);
        
        if ($result['success']) {
            header('Location: ' . $result['redirect']);
        } else {
            header('Location: /?error=' . urlencode($result['message']));
        }
        exit;
    }

    public function logout(): void {
        $this->auth->logout();
        header('Location: /irna_site/public/');
        exit;
    }

    public function verifyEmail(): void {
        $token = $_GET['token'] ?? '';
        $result = $this->auth->verifyEmail($token);

        if ($result['success']) {
            header('Location: /irna_site/public/?message=' . urlencode($result['message']));
        } else {
            header('Location: /irna_site/public/?error=' . urlencode($result['message']));
        }
        exit;
    }

    public function manageUsers(): void {
        require dirname(__DIR__, 2) . '/templates/auth/manage-users.php';
    }

    public function changeUserRole(): void {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            echo json_encode(['success' => false, 'message' => 'Method not allowed']);
            return;
        }

        $userId = (int) ($_POST['user_id'] ?? 0);
        $newRole = $_POST['role'] ?? '';

        $result = $this->auth->changeUserRole($userId, $newRole);
        echo json_encode($result);
    }
}