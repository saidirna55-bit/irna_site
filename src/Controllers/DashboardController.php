<?php

namespace App\Controllers;

use App\Auth;
use App\Database;
use App\Models\Car;

class DashboardController {
    private Auth $auth;
    private Database $db;

    public function __construct() {
        $this->auth = Auth::getInstance();
        $this->db = Database::getInstance();
    }

    public function superadmin(): void {
        // Get statistics for superadmin dashboard
        $stats = [
            'total_users' => $this->getTotalUsers(),
            'total_admins' => $this->getTotalAdmins(),
            'total_members' => $this->getTotalMembers(),
            'recent_transactions' => $this->getRecentTransactions()
        ];

        $carModel = new Car();
        $carStatusCounts = $carModel->getStatusCounts();

        require dirname(__DIR__, 2) . '/templates/dashboard/superadmin.php';
    }

    public function admin(): void {
        // Get statistics for admin dashboard
        $stats = [
            'total_members' => $this->getTotalMembers(),
            'unread_messages' => $this->getUnreadMessagesCount(),
            'recent_transactions' => $this->getRecentTransactions()
        ];

        $carModel = new Car();
        $carStatusCounts = $carModel->getStatusCounts();

        require dirname(__DIR__, 2) . '/templates/dashboard/admin.php';
    }

    public function member(): void {
        // Get member-specific information
        $stats = [
            'profile_completion' => $this->getProfileCompletion(),
            'recent_activities' => $this->getMemberActivities()
        ];

        $carModel = new Car();
        $availableCars = $carModel->findAvailable();

        require dirname(__DIR__, 2) . '/templates/dashboard/member.php';
    }

    private function getTotalUsers(): int {
        $stmt = $this->db->query("SELECT COUNT(*) as count FROM users");
        return (int) $stmt->fetch()['count'];
    }

    private function getTotalAdmins(): int {
        $stmt = $this->db->query("SELECT COUNT(*) as count FROM users WHERE role = 'admin'");
        return (int) $stmt->fetch()['count'];
    }

    private function getTotalMembers(): int {
        $stmt = $this->db->query("SELECT COUNT(*) as count FROM users WHERE role = 'member'");
        return (int) $stmt->fetch()['count'];
    }

    private function getUnreadMessagesCount(): int {
        $currentUser = $this->auth->getCurrentUser();
        $stmt = $this->db->query(
            "SELECT COUNT(*) as count FROM messages WHERE receiver_id = ? AND is_read = FALSE",
            [$currentUser['id']]
        );
        return (int) $stmt->fetch()['count'];
    }

    private function getRecentTransactions(int $limit = 10): array {
        // This will be implemented when we add the car rental functionality
        return [];
    }

    private function getProfileCompletion(): int {
        $currentUser = $this->auth->getCurrentUser();
        $fields = ['full_name', 'email', 'phone_number', 'address', 'profile_photo'];
        $completedFields = 0;

        $stmt = $this->db->query("SELECT * FROM users WHERE id = ?", [$currentUser['id']]);
        $user = $stmt->fetch();

        foreach ($fields as $field) {
            if (!empty($user[$field])) {
                $completedFields++;
            }
        }

        return (int) (($completedFields / count($fields)) * 100);
    }

    private function getMemberActivities(int $limit = 5): array {
        $currentUser = $this->auth->getCurrentUser();
        
        // This will be expanded when we add more features
        $stmt = $this->db->query(
            "SELECT * FROM messages 
             WHERE sender_id = ? OR receiver_id = ?
             ORDER BY created_at DESC 
             LIMIT ?",
            [$currentUser['id'], $currentUser['id'], $limit]
        );

        return $stmt->fetchAll();
    }
}

