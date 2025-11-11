<?php

namespace App\Controllers;

use App\Profile;
use App\Auth;

class ProfileController {
    private Profile $profile;
    private Auth $auth;

    public function __construct() {
        $this->profile = Profile::getInstance();
        $this->auth = Auth::getInstance();
    }

    public function show(): void {
        $userId = $this->auth->getCurrentUser()['id'];
        $userProfile = $this->profile->getUserProfile($userId);
        
        require dirname(__DIR__, 2) . '/templates/profile/show.php';
    }

    public function edit(): void {
        $userId = $this->auth->getCurrentUser()['id'];
        $userProfile = $this->profile->getUserProfile($userId);
        
        require dirname(__DIR__, 2) . '/templates/profile/edit.php';
    }

    public function update(): array {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            return ['success' => false, 'message' => 'Invalid request method'];
        }

        $userId = $this->auth->getCurrentUser()['id'];

        // If a profile photo was uploaded, handle it first
        if (isset($_FILES['profile_photo']) && !empty($_FILES['profile_photo']['tmp_name'])) {
            $photoResult = $this->profile->updateProfilePhoto($userId, $_FILES['profile_photo']);
            if (!$photoResult['success']) {
                return $photoResult; // return error about photo upload
            }
        }

        $data = [
            'full_name' => $_POST['full_name'] ?? '',
            'phone_number' => $_POST['phone_number'] ?? '',
            'address' => $_POST['address'] ?? ''
        ];

        $updateResult = $this->profile->updateProfile($userId, $data);

        // If photo was updated, merge photo_url into response
        if (isset($photoResult) && $photoResult['success']) {
            $updateResult['photo_url'] = $photoResult['photo_url'] ?? null;
        }

        return $updateResult;
    }

    public function updatePhoto(): array {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            return ['success' => false, 'message' => 'Invalid request method'];
        }

        if (!isset($_FILES['profile_photo'])) {
            return ['success' => false, 'message' => 'No file uploaded'];
        }

        $userId = $this->auth->getCurrentUser()['id'];
        return $this->profile->updateProfilePhoto($userId, $_FILES['profile_photo']);
    }

    public function changePassword(): array {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            return ['success' => false, 'message' => 'Invalid request method'];
        }

        $currentPassword = $_POST['current_password'] ?? '';
        $newPassword = $_POST['new_password'] ?? '';
        $confirmPassword = $_POST['confirm_password'] ?? '';

        if ($newPassword !== $confirmPassword) {
            return ['success' => false, 'message' => 'New passwords do not match'];
        }

        $userId = $this->auth->getCurrentUser()['id'];
        return $this->profile->changePassword($userId, $currentPassword, $newPassword);
    }
}