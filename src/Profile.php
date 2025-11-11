<?php

namespace App;

use PDO;
use App\Config;

class Profile {
    private Database $db;
    private Auth $auth;
    private static $instance = null;

    private function __construct() {
        $this->db = Database::getInstance();
        $this->auth = Auth::getInstance();
    }

    public static function getInstance(): self {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    public function getUserProfile(int $userId): ?array {
        try {
            $sql = "SELECT id, email, role, full_name, phone_number, address, profile_photo, 
                          created_at, updated_at 
                   FROM users 
                   WHERE id = ?";
            
            $stmt = $this->db->query($sql, [$userId]);
            $profile = $stmt->fetch();

            if (!$profile) {
                return null;
            }

            // Remove sensitive information
            unset($profile['password']);
            
            return $profile;
        } catch (\Exception $e) {
            throw new \Exception('Failed to fetch profile: ' . $e->getMessage());
        }
    }

    public function updateProfile(int $userId, array $data): array {
        try {
            // Verify user has permission to update this profile
            if (!$this->canEditProfile($userId)) {
                return ['success' => false, 'message' => 'Unauthorized access'];
            }

            $allowedFields = [
                'full_name',
                'phone_number',
                'address'
            ];

            $updates = [];
            $params = [];

            foreach ($allowedFields as $field) {
                if (isset($data[$field])) {
                    $updates[] = "{$field} = ?";
                    $params[] = $data[$field];
                }
            }

            if (empty($updates)) {
                return ['success' => false, 'message' => 'No fields to update'];
            }

            $params[] = $userId;
            $sql = "UPDATE users SET " . implode(', ', $updates) . " WHERE id = ?";
            
            $this->db->query($sql, $params);

            return [
                'success' => true,
                'message' => 'Profile updated successfully',
                'profile' => $this->getUserProfile($userId)
            ];
        } catch (\Exception $e) {
            return ['success' => false, 'message' => 'Update failed: ' . $e->getMessage()];
        }
    }

    public function updateProfilePhoto(int $userId, array $file): array {
        try {
            if (!$this->canEditProfile($userId)) {
                return ['success' => false, 'message' => 'Unauthorized access'];
            }

            // Validate file
            if (!$this->isValidImage($file)) {
                error_log("Profile photo validation failed for user {$userId}. File info: " . print_r($file, true));
                return ['success' => false, 'message' => 'Invalid image file'];
            }

            // Create uploads directory if it doesn't exist
            $uploadDir = dirname(__DIR__) . '/public/uploads/profile_photos';
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0755, true);
            }

            // Generate unique filename
            $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
            $filename = uniqid('profile_') . '.' . $extension;
            $filepath = $uploadDir . '/' . $filename;

            // Move uploaded file
            if (!move_uploaded_file($file['tmp_name'], $filepath)) {
                error_log("move_uploaded_file failed. tmp_name: " . ($file['tmp_name'] ?? 'NULL') . ", dest: {$filepath}");
                return ['success' => false, 'message' => 'Failed to upload image'];
            }

            // Delete old profile photo if exists
            $oldProfile = $this->getUserProfile($userId);
            if ($oldProfile['profile_photo']) {
                $oldPath = $uploadDir . '/' . basename($oldProfile['profile_photo']);
                if (file_exists($oldPath)) {
                    unlink($oldPath);
                }
            }

            // Update database with new photo path (store full public URL so templates resolve correctly)
            $photoUrl = Config::get('APP_URL') . '/public/uploads/profile_photos/' . $filename;
            $this->db->query(
                "UPDATE users SET profile_photo = ? WHERE id = ?",
                [$photoUrl, $userId]
            );

            return [
                'success' => true,
                'message' => 'Profile photo updated successfully',
                'photo_url' => $photoUrl
            ];
        } catch (\Exception $e) {
            return ['success' => false, 'message' => 'Photo update failed: ' . $e->getMessage()];
        }
    }

    public function changePassword(int $userId, string $currentPassword, string $newPassword): array {
        try {
            if (!$this->canEditProfile($userId)) {
                return ['success' => false, 'message' => 'Unauthorized access'];
            }

            // Verify current password
            $sql = "SELECT password FROM users WHERE id = ?";
            $stmt = $this->db->query($sql, [$userId]);
            $user = $stmt->fetch();

            if (!password_verify($currentPassword, $user['password'])) {
                return ['success' => false, 'message' => 'Current password is incorrect'];
            }

            // Validate new password
            if (strlen($newPassword) < 8) {
                return ['success' => false, 'message' => 'Password must be at least 8 characters long'];
            }

            // Update password
            $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);
            $this->db->query(
                "UPDATE users SET password = ? WHERE id = ?",
                [$hashedPassword, $userId]
            );

            return ['success' => true, 'message' => 'Password changed successfully'];
        } catch (\Exception $e) {
            return ['success' => false, 'message' => 'Password change failed: ' . $e->getMessage()];
        }
    }

    private function canEditProfile(int $userId): bool {
        $currentUser = $this->auth->getCurrentUser();
        
        // User can edit their own profile
        if ($currentUser['id'] === $userId) {
            return true;
        }

        // Superadmin can edit any profile
        if ($this->auth->isSuperAdmin()) {
            return true;
        }

        return false;
    }

    private function isValidImage(array $file): bool {
        // Check if file was uploaded
        if (!isset($file['tmp_name']) || empty($file['tmp_name'])) {
            return false;
        }

        // Verify file is an image
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mimeType = finfo_file($finfo, $file['tmp_name']);
        finfo_close($finfo);

        $allowedTypes = [
            'image/jpeg',
            'image/png',
            'image/gif'
        ];

        if (!in_array($mimeType, $allowedTypes)) {
            return false;
        }

        // Verify file size (max 5MB)
        if ($file['size'] > 5 * 1024 * 1024) {
            return false;
        }

        return true;
    }
}