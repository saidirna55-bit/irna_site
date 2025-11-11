<?php

namespace App;

use Pusher\Pusher;

class Chat {
    private Database $db;
    private Auth $auth;
    private static $instance = null;
    private Pusher $pusher;

    private function __construct() {
        $this->db = Database::getInstance();
        $this->auth = Auth::getInstance();
        
        // Initialize Pusher
        $config = Config::getPusherConfig();
        $this->pusher = new Pusher(
            $config['key'],
            $config['secret'],
            $config['app_id'],
            [
                'cluster' => $config['cluster'],
                'useTLS' => true
            ]
        );
    }

    public static function getInstance(): self {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    public function sendMessage(string $message): array {
        try {
            $currentUser = $this->auth->getCurrentUser();
            if (!$currentUser) {
                return ['success' => false, 'message' => 'Unauthorized'];
            }

            // Get all admin users to notify
            $adminIds = $this->getAdminIds();
            if (empty($adminIds)) {
                return ['success' => false, 'message' => 'No admin available'];
            }

            // Insert a single message targeted to the first available admin
            $firstAdminId = (int) $adminIds[0];
            $sql = "INSERT INTO messages (sender_id, receiver_id, message) VALUES (?, ?, ?)";
            $this->db->query($sql, [$currentUser['id'], $firstAdminId, $message]);

            // Create notifications for admins
            $notificationData = [
                'title' => 'New Message',
                'message' => "New message from " . $currentUser['full_name'],
                'sender_id' => $currentUser['id'],
                'sender_name' => $currentUser['full_name']
            ];

            // Insert notifications and trigger Pusher events
            foreach ($adminIds as $adminId) {
                $this->createNotification($adminId, $notificationData);
            }

            // Trigger a single Pusher event for real-time updates
            $this->pusher->trigger('chat-channel', 'new-message', [
                'message' => $message,
                'sender_id' => $currentUser['id'],
                'sender_name' => $currentUser['full_name'],
                'receiver_id' => $firstAdminId,
                'timestamp' => date('Y-m-d H:i:s')
            ]);

            return ['success' => true, 'message' => 'Message sent successfully'];
        } catch (\Exception $e) {
            return ['success' => false, 'message' => 'Failed to send message: ' . $e->getMessage()];
        }
    }

    public function replyToMessage(int $userId, string $message): array {
        try {
            $currentUser = $this->auth->getCurrentUser();
            if (!$this->auth->isAdmin()) {
                return ['success' => false, 'message' => 'Unauthorized'];
            }

            // Insert reply
            $sql = "INSERT INTO messages (sender_id, receiver_id, message) VALUES (?, ?, ?)";
            $this->db->query($sql, [$currentUser['id'], $userId, $message]);

            // Create notification for the user
            $notificationData = [
                'title' => 'Support Reply',
                'message' => "New reply from support",
                'sender_id' => $currentUser['id'],
                'sender_name' => $currentUser['full_name']
            ];

            $this->createNotification($userId, $notificationData);

            // Trigger Pusher event
            $this->pusher->trigger('chat-channel', 'new-message', [
                'message' => $message,
                'sender_id' => $currentUser['id'],
                'sender_name' => $currentUser['full_name'],
                'receiver_id' => $userId,
                'timestamp' => date('Y-m-d H:i:s')
            ]);

            return ['success' => true, 'message' => 'Reply sent successfully'];
        } catch (\Exception $e) {
            return ['success' => false, 'message' => 'Failed to send reply: ' . $e->getMessage()];
        }
    }

    public function getMessages(?int $userId = null): array {
        try {
            $currentUser = $this->auth->getCurrentUser();
            
            if ($userId === null) {
                $userId = $currentUser['id'];
            }

            // Check permission
            if (!$this->auth->isAdmin() && $userId !== $currentUser['id']) {
                return ['success' => false, 'message' => 'Unauthorized'];
            }

         $sql = "SELECT m.*, 
                 u_sender.full_name as sender_name,
                 u_receiver.full_name as receiver_name
             FROM messages m
             JOIN users u_sender ON m.sender_id = u_sender.id
             JOIN users u_receiver ON m.receiver_id = u_receiver.id
             WHERE m.sender_id = ? OR m.receiver_id = ?
             ORDER BY m.created_at ASC
             LIMIT 50";

            $stmt = $this->db->query($sql, [$userId, $userId]);
            $messages = $stmt->fetchAll();

            // Mark messages as read if admin is viewing
            if ($this->auth->isAdmin()) {
                $this->markMessagesAsRead($userId);
            }

            return ['success' => true, 'messages' => $messages];
        } catch (\Exception $e) {
            return ['success' => false, 'message' => 'Failed to fetch messages: ' . $e->getMessage()];
        }
    }

    private function createNotification(int $userId, array $data): void {
        // Store sender info in notifications so UI can show who sent it
        $sql = "INSERT INTO notifications (user_id, type, title, message, sender_id, sender_name) VALUES (?, 'chat', ?, ?, ?, ?)";
        $this->db->query($sql, [$userId, $data['title'], $data['message'], $data['sender_id'] ?? null, $data['sender_name'] ?? null]);

        // Trigger Pusher notification event
        $this->pusher->trigger('notifications-channel', 'new-notification', [
            'user_id' => $userId,
            'notification' => [
                'title' => $data['title'],
                'message' => $data['message'],
                'sender_id' => $data['sender_id'],
                'sender_name' => $data['sender_name'],
                'timestamp' => date('Y-m-d H:i:s')
            ]
        ]);
    }

    private function getAdminIds(): array {
        $sql = "SELECT id FROM users WHERE role IN ('admin', 'superadmin')";
        $stmt = $this->db->query($sql);
        return array_column($stmt->fetchAll(), 'id');
    }

    private function markMessagesAsRead(int $userId): void {
        $sql = "UPDATE messages SET is_read = TRUE 
                WHERE receiver_id = ? AND sender_id = ? AND is_read = FALSE";
        $this->db->query($sql, [$this->auth->getCurrentUser()['id'], $userId]);

        // Also mark related notifications as read so the admin notification count is accurate.
        try {
            $notifSql = "UPDATE notifications SET is_read = TRUE WHERE user_id = ? AND sender_id = ? AND is_read = FALSE";
            $this->db->query($notifSql, [$this->auth->getCurrentUser()['id'], $userId]);
        } catch (\Exception $e) {
            // Log but don't break flow
            error_log('Failed to mark notifications as read: ' . $e->getMessage());
        }
    }

    public function getUnreadCount(): int {
        $currentUser = $this->auth->getCurrentUser();
        if (!$this->auth->isAdmin()) {
            return 0;
        }

        $sql = "SELECT COUNT(*) as count FROM messages 
                WHERE receiver_id = ? AND is_read = FALSE";
        $stmt = $this->db->query($sql, [$currentUser['id']]);
        return (int) $stmt->fetch()['count'];
    }

    // Notifications
    public function getNotifications(?int $userId = null): array {
        try {
            $currentUser = $this->auth->getCurrentUser();
            if ($userId === null) {
                $userId = $currentUser['id'];
            }

            // Only admins can fetch their notifications
            if (!$this->auth->isAdmin()) {
                return [];
            }

            $sql = "SELECT id, type, title, message, is_read, created_at, sender_id, sender_name FROM notifications WHERE user_id = ? ORDER BY created_at DESC LIMIT 50";
            $stmt = $this->db->query($sql, [$userId]);
            return $stmt->fetchAll();
    } catch (\Exception $e) {
            error_log('Error fetching notifications: ' . $e->getMessage());
            return [];
        }
    }

    public function getNotificationsCount(?int $userId = null): int {
        try {
            $currentUser = $this->auth->getCurrentUser();
            if ($userId === null) {
                $userId = $currentUser['id'];
            }

            if (!$this->auth->isAdmin()) {
                return 0;
            }

            $sql = "SELECT COUNT(*) as count FROM notifications WHERE user_id = ? AND is_read = FALSE";
            $stmt = $this->db->query($sql, [$userId]);
            return (int) $stmt->fetch()['count'];
        } catch (\Exception $e) {
            error_log('Error counting notifications: ' . $e->getMessage());
            return 0;
        }
    }

    public function getConversations(?int $adminId = null): array {
        try {
            $currentUser = $this->auth->getCurrentUser();
            if ($adminId === null) {
                $adminId = $currentUser['id'];
            }

            // Only admins can fetch conversations
            if (!$this->auth->isAdmin()) {
                return [];
            }

            // Find distinct member ids that have messages with this admin
            $sql = "SELECT DISTINCT u.id as user_id, u.full_name as user_name
                    FROM users u
                    JOIN messages m ON (m.sender_id = u.id OR m.receiver_id = u.id)
                    WHERE u.role = 'member' AND (m.sender_id = ? OR m.receiver_id = ?)
                    ORDER BY u.full_name ASC";
            $stmt = $this->db->query($sql, [$adminId, $adminId]);
            $users = $stmt->fetchAll();

            $conversations = [];
            foreach ($users as $u) {
                // last message between admin and this user
                $stmt2 = $this->db->query(
                    "SELECT message, created_at FROM messages WHERE (sender_id = ? AND receiver_id = ?) OR (sender_id = ? AND receiver_id = ?) ORDER BY created_at DESC LIMIT 1",
                    [$u['user_id'], $adminId, $adminId, $u['user_id']]
                );
                $last = $stmt2->fetch();

                // unread count (messages from user to admin that are unread)
                $stmt3 = $this->db->query(
                    "SELECT COUNT(*) as count FROM messages WHERE sender_id = ? AND receiver_id = ? AND is_read = FALSE",
                    [$u['user_id'], $adminId]
                );
                $unread = (int) $stmt3->fetch()['count'];

                $conversations[] = [
                    'user_id' => $u['user_id'],
                    'user_name' => $u['user_name'],
                    'last_message' => $last['message'] ?? '',
                    'last_message_time' => $last['created_at'] ?? null,
                    'unread_count' => $unread
                ];
            }

            return $conversations;
        } catch (\Exception $e) {
            error_log('Error fetching conversations: ' . $e->getMessage());
            return [];
        }
    }
}