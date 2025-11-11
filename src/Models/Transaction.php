<?php

namespace App\Models;

use App\Database;
use PDO;

class Transaction
{
    private PDO $pdo;

    public function __construct()
    {
        $this->pdo = Database::getInstance()->getConnection();
    }

    public function findAll(): array
    {
        $sql = "SELECT t.*, u.full_name, c.brand, c.model 
                FROM transactions t
                JOIN users u ON t.user_id = u.id
                JOIN cars c ON t.car_id = c.id
                ORDER BY t.created_at DESC";
        $stmt = $this->pdo->query($sql);
        return $stmt->fetchAll();
    }

    public function findByUserId(int $userId): array
    {
        $sql = "SELECT t.*, c.brand, c.model, c.photo 
                FROM transactions t
                JOIN cars c ON t.car_id = c.id
                WHERE t.user_id = :user_id
                ORDER BY t.created_at DESC";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([':user_id' => $userId]);
        return $stmt->fetchAll();
    }

    public function findById(int $id): ?array
    {
        $stmt = $this->pdo->prepare("SELECT * FROM transactions WHERE id = :id");
        $stmt->execute([':id' => $id]);
        $transaction = $stmt->fetch();
        return $transaction ?: null;
    }

    public function create(array $data): ?int
    {
        $sql = "INSERT INTO transactions (user_id, car_id, start_date, end_date, total_price) 
                VALUES (:user_id, :car_id, :start_date, :end_date, :total_price)";
        $stmt = $this->pdo->prepare($sql);
        $success = $stmt->execute([
            ':user_id' => $data['user_id'],
            ':car_id' => $data['car_id'],
            ':start_date' => $data['start_date'],
            ':end_date' => $data['end_date'],
            ':total_price' => $data['total_price'],
        ]);

        if ($success) {
            return (int)$this->pdo->lastInsertId();
        }
        return null;
    }

    public function updateStatus(int $id, string $status): bool
    {
        $sql = "UPDATE transactions SET status = :status WHERE id = :id";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([':status' => $status, ':id' => $id]);
    }

    public function uploadPaymentProof(int $id, string $filePath): bool
    {
        $sql = "UPDATE transactions SET payment_proof = :payment_proof, status = 'pending_verification' WHERE id = :id";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([':payment_proof' => $filePath, ':id' => $id]);
    }
}