<?php

namespace App;

use PDO;
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception as PHPMailerException;

class Auth {
    private Database $db;
    private static $instance = null;

    private function __construct() {
        $this->db = Database::getInstance();
    }

    public static function getInstance(): self {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    public function register(array $userData): array {
        try {
            // Check if email already exists
            $stmt = $this->db->query("SELECT id FROM users WHERE email = ?", [$userData['email']]);
            if ($stmt->rowCount() > 0) {
                return ['success' => false, 'message' => 'Email already registered'];
            }

            // Hash password
            $hashedPassword = password_hash($userData['password'], PASSWORD_DEFAULT);

            // Insert user
            $sql = "INSERT INTO users (email, password, full_name, phone_number, address) VALUES (?, ?, ?, ?, ?)";
            $this->db->query($sql, [
                $userData['email'],
                $hashedPassword,
                $userData['full_name'],
                $userData['phone_number'] ?? null,
                $userData['address'] ?? null
            ]);

            $userId = $this->db->getConnection()->lastInsertId();

            // Generate verification token
            $token = bin2hex(random_bytes(32));
            $expires = date('Y-m-d H:i:s', strtotime('+24 hours'));
            
            $sql = "INSERT INTO email_verifications (user_id, token, expires_at) VALUES (?, ?, ?)";
            $this->db->query($sql, [$userId, $token, $expires]);

            // Send verification email
            $this->sendVerificationEmail($userData['email'], $token);

            return ['success' => true, 'message' => 'Registration successful. Please check your email for verification.'];
        } catch (\Exception $e) {
            return ['success' => false, 'message' => 'Registration failed: ' . $e->getMessage()];
        }
    }

    public function login(string $email, string $password): array {
        try {
            // Select additional fields needed for session (full_name, profile_photo)
            $sql = "SELECT id, email, password, role, is_verified, full_name, profile_photo FROM users WHERE email = ?";
            $stmt = $this->db->query($sql, [$email]);
            $user = $stmt->fetch();

            if (!$user) {
                return ['success' => false, 'message' => 'Invalid email or password'];
            }

            if (!password_verify($password, $user['password'])) {
                return ['success' => false, 'message' => 'Invalid email or password'];
            }

            if (!$user['is_verified']) {
                return ['success' => false, 'message' => 'Please verify your email first'];
            }

            // Start session and store user data (include full_name and profile_photo)
            if (session_status() !== PHP_SESSION_ACTIVE) {
                session_start();
            }
            $_SESSION['user'] = [
                'id' => $user['id'],
                'email' => $user['email'],
                'role' => $user['role'],
                'full_name' => $user['full_name'] ?? null,
                'profile_photo' => $user['profile_photo'] ?? null
            ];

            // Return success with redirect URL based on role
            $redirectUrl = $this->getDashboardUrl($user['role']);
            return ['success' => true, 'redirect' => $redirectUrl];

        } catch (\Exception $e) {
            return ['success' => false, 'message' => 'Login failed: ' . $e->getMessage()];
        }
    }

    public function verifyEmail(string $token): array {
        try {
            $sql = "SELECT user_id, expires_at FROM email_verifications WHERE token = ?";
            $stmt = $this->db->query($sql, [$token]);
            $verification = $stmt->fetch();

            if (!$verification) {
                return ['success' => false, 'message' => 'Invalid verification token'];
            }

            if (strtotime($verification['expires_at']) < time()) {
                return ['success' => false, 'message' => 'Verification token has expired'];
            }

            // Update user verification status
            $this->db->query(
                "UPDATE users SET is_verified = TRUE WHERE id = ?",
                [$verification['user_id']]
            );

            // Delete used token
            $this->db->query(
                "DELETE FROM email_verifications WHERE token = ?",
                [$token]
            );

            return ['success' => true, 'message' => 'Email verified successfully'];
        } catch (\Exception $e) {
            return ['success' => false, 'message' => 'Verification failed: ' . $e->getMessage()];
        }
    }

    public function changeUserRole(int $userId, string $newRole): array {
        try {
            // Check if current user is superadmin
            if (!$this->isSuperAdmin()) {
                return ['success' => false, 'message' => 'Unauthorized access'];
            }

            // Validate new role
            if (!in_array($newRole, ['admin', 'member'])) {
                return ['success' => false, 'message' => 'Invalid role'];
            }

            // Update user role
            $this->db->query(
                "UPDATE users SET role = ? WHERE id = ?",
                [$newRole, $userId]
            );

            return ['success' => true, 'message' => "User role updated to {$newRole}"];
        } catch (\Exception $e) {
            return ['success' => false, 'message' => 'Role change failed: ' . $e->getMessage()];
        }
    }

    private function sendVerificationEmail(string $email, string $token): void {
        $mail = new PHPMailer(true);
        $config = Config::getMailConfig();

        error_log("Attempting to send verification email to: " . $email);
        error_log("Mail config: " . print_r($config, true));

        try {
            // Enable debug output
            $mail->SMTPDebug = 2; // 2 = debug output
            $mail->Debugoutput = function($str, $level) {
                error_log("PHPMailer debug: $str");
            };
            $mail->isSMTP();
            $mail->Host = $config['host'];
            $mail->SMTPAuth = true;
            $mail->Username = $config['username'];
            $mail->Password = $config['password'];
            $mail->SMTPSecure = $config['encryption'];
            $mail->Port = $config['port'];

            $mail->setFrom($config['username'], $config['from_name']);
            $mail->addAddress($email);

            $mail->isHTML(true);
            $mail->Subject = 'Verify Your Email Address';

            $verificationUrl = 'http://localhost/irna_site/public/verify-email?token=' . $token;
            $mail->Body = "
                <h2>Verifikasi Email Anda</h2>
                <p>Terima kasih telah mendaftar di " . Config::get('APP_NAME') . "!</p>
                <p>Silakan klik tombol di bawah ini untuk memverifikasi email Anda:</p>
                <p style='margin: 25px 0;'>
                    <a href='{$verificationUrl}' 
                       style='background-color: #007bff; 
                              color: #ffffff; 
                              padding: 12px 30px; 
                              text-decoration: none; 
                              border-radius: 5px;
                              display: inline-block;'>
                        Verifikasi Email
                    </a>
                </p>
                <p>Atau klik link berikut:</p>
                <p><a href='{$verificationUrl}'>{$verificationUrl}</a></p>
                <p>Link ini akan kadaluarsa dalam 24 jam.</p>
                <p>Jika Anda tidak mendaftar di " . Config::get('APP_NAME') . ", Anda bisa mengabaikan email ini.</p>";

            if (!$mail->send()) {
                error_log("Email sending failed: " . $mail->ErrorInfo);
                throw new \Exception('Email could not be sent: ' . $mail->ErrorInfo);
            }
            error_log("Verification email sent successfully to: " . $email);
        } catch (PHPMailerException $e) {
            error_log("PHPMailer Exception: " . $e->getMessage());
            error_log("Debug info: " . $mail->ErrorInfo);
            throw new \Exception('Email could not be sent: ' . $e->getMessage());
        } catch (\Exception $e) {
            error_log("General Exception while sending email: " . $e->getMessage());
            throw new \Exception('Email could not be sent: ' . $e->getMessage());
        }
    }

    private function getDashboardUrl(string $role): string {
        return match ($role) {
            'superadmin' => '/irna_site/public/dashboard/superadmin',
            'admin' => '/irna_site/public/dashboard/admin',
            'member' => '/irna_site/public/dashboard/member',
            default => '/irna_site/public/dashboard'
        };
    }

    public function isLoggedIn(): bool {
        return isset($_SESSION['user']);
    }

    public function isSuperAdmin(): bool {
        return $this->isLoggedIn() && $_SESSION['user']['role'] === 'superadmin';
    }

    public function isAdmin(): bool {
        return $this->isLoggedIn() && in_array($_SESSION['user']['role'], ['admin', 'superadmin']);
    }

    public function getCurrentUser(): ?array {
        return $_SESSION['user'] ?? null;
    }

    public function logout(): void {
        session_destroy();
    }

    public function getAllUsers(): array {
        try {
            $sql = "SELECT id, email, role, full_name, is_verified, created_at 
                    FROM users 
                    ORDER BY created_at DESC";
            
            $stmt = $this->db->query($sql);
            return $stmt->fetchAll();
        } catch (\Exception $e) {
            error_log('Error fetching users: ' . $e->getMessage());
            return [];
        }
    }
}