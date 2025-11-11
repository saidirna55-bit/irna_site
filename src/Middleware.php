<?php

namespace App;

class Middleware {
    private Auth $auth;

    public function __construct() {
        $this->auth = Auth::getInstance();
    }

    public function requireAuth(): void {
        if (!$this->auth->isLoggedIn()) {
            header('Location: /irna_site/public/');
            exit;
        }
    }

    public function requireAdmin(): void {
        if (!$this->auth->isAdmin()) {
            header('Location: /irna_site/public/dashboard/member');
            exit;
        }
    }

    public function requireSuperAdmin(): void {
        if (!$this->auth->isSuperAdmin()) {
            $role = strtolower($this->auth->getCurrentUser()['role']);
            header('Location: /irna_site/public/dashboard/' . $role);
            exit;
        }
    }

    public function redirectIfAuthenticated(): void {
        if ($this->auth->isLoggedIn()) {
            $role = strtolower($this->auth->getCurrentUser()['role']);
            header('Location: /irna_site/public/dashboard/' . $role);
            exit;
        }
    }
}