<?php

namespace App\Controllers;

use App\Chat;
use App\Auth;

class ChatController {
    private Chat $chat;
    private Auth $auth;

    public function __construct() {
        $this->chat = Chat::getInstance();
        $this->auth = Auth::getInstance();
    }

    public function sendMessage(): void {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            echo json_encode(['success' => false, 'message' => 'Method not allowed']);
            return;
        }

        $data = json_decode(file_get_contents('php://input'), true);
        $message = $data['message'] ?? '';

        if (empty($message)) {
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => 'Message cannot be empty']);
            return;
        }

        $result = $this->chat->sendMessage($message);
        echo json_encode($result);
    }

    public function replyToMessage(): void {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            echo json_encode(['success' => false, 'message' => 'Method not allowed']);
            return;
        }

        $data = json_decode(file_get_contents('php://input'), true);
        $userId = (int) ($data['user_id'] ?? 0);
        $message = $data['message'] ?? '';

        if (empty($message) || $userId === 0) {
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => 'Invalid request data']);
            return;
        }

        $result = $this->chat->replyToMessage($userId, $message);
        echo json_encode($result);
    }

    public function getMessages(): void {
        $userId = isset($_GET['user_id']) ? (int) $_GET['user_id'] : null;
        $result = $this->chat->getMessages($userId);
        echo json_encode($result);
    }

    public function getConversations(): void {
        $userId = isset($_GET['user_id']) ? (int) $_GET['user_id'] : null;
        $conversations = $this->chat->getConversations($userId);
        header('Content-Type: application/json');
        echo json_encode(['conversations' => $conversations]);
    }

    public function getNotifications(): void {
        $userId = isset($_GET['user_id']) ? (int) $_GET['user_id'] : null;
        $notifications = $this->chat->getNotifications($userId);
        header('Content-Type: application/json');
        echo json_encode($notifications);
    }

    public function getNotificationsCount(): void {
        $userId = isset($_GET['user_id']) ? (int) $_GET['user_id'] : null;
        $count = $this->chat->getNotificationsCount($userId);
        header('Content-Type: application/json');
        echo json_encode(['success' => true, 'count' => $count]);
    }

    public function getUnreadCount(): void {
        $count = $this->chat->getUnreadCount();
        echo json_encode(['success' => true, 'count' => $count]);
    }

    public function showAdminChat(): void {
        if (!$this->auth->isAdmin()) {
            header('Location: /dashboard');
            exit;
        }

        $userId = (int) ($_GET['user_id'] ?? 0);
        if ($userId > 0) {
            $messages = $this->chat->getMessages($userId)['messages'] ?? [];
        } else {
            $messages = [];
        }

        require dirname(__DIR__, 2) . '/templates/chat/admin.php';
    }
}