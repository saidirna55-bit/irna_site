<?php

namespace App\Models;

use App\Database;
use PDO;

class Car
{
    private PDO $pdo;

    public function __construct()
    {
        $this->pdo = Database::getInstance()->getConnection();
    }

    public function findAll(): array
    {
        $stmt = $this->pdo->query("SELECT * FROM cars ORDER BY created_at DESC");
        return $stmt->fetchAll();
    }

    public function findAvailable(): array
    {
        $stmt = $this->pdo->query("SELECT * FROM cars WHERE status = 'available' ORDER BY created_at DESC");
        return $stmt->fetchAll();
    }

    public function findById(int $id): ?array
    {
        $stmt = $this->pdo->prepare("SELECT * FROM cars WHERE id = :id");
        $stmt->execute([':id' => $id]);
        $car = $stmt->fetch();
        return $car ?: null;
    }

    public function create(array $data): bool
    {
        $sql = "INSERT INTO cars (brand, model, year, license_plate, transmission, daily_rate, photo) 
                VALUES (:brand, :model, :year, :license_plate, :transmission, :daily_rate, :photo)";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([
            ':brand' => $data['brand'],
            ':model' => $data['model'],
            ':year' => $data['year'],
            ':license_plate' => $data['license_plate'],
            ':transmission' => $data['transmission'],
            ':daily_rate' => $data['daily_rate'],
            ':photo' => $data['photo'] ?? null,
        ]);
    }

    public function update(int $id, array $data): bool
    {
        $sql = "UPDATE cars SET 
                    brand = :brand, 
                    model = :model, 
                    year = :year, 
                    license_plate = :license_plate, 
                    transmission = :transmission, 
                    daily_rate = :daily_rate, 
                    status = :status,
                    photo = :photo
                WHERE id = :id";
        
        $params = [
            ':id' => $id,
            ':brand' => $data['brand'],
            ':model' => $data['model'],
            ':year' => $data['year'],
            ':license_plate' => $data['license_plate'],
            ':transmission' => $data['transmission'],
            ':daily_rate' => $data['daily_rate'],
            ':status' => $data['status'],
            ':photo' => $data['photo']
        ];

        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute($params);
    }

    public function delete(int $id): bool
    {
        $stmt = $this->pdo->prepare("DELETE FROM cars WHERE id = :id");
        return $stmt->execute([':id' => $id]);
    }

    public function getStatusCounts(): array
    {
        $stmt = $this->pdo->query("SELECT status, COUNT(*) as count FROM cars GROUP BY status");
        return $stmt->fetchAll(PDO::FETCH_KEY_PAIR);
    }
}