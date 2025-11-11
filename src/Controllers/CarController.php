<?php

namespace App\Controllers;

use App\Models\Car;

class CarController
{
    private Car $carModel;

    public function __construct()
    {
        $this->carModel = new Car();
    }

    public function index()
    {
        $cars = $this->carModel->findAll();
        require_once __DIR__ . '/../../templates/cars/index.php';
    }

    public function create()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $photoPath = $this->handlePhotoUpload();
            $data = [
                'brand' => $_POST['brand'],
                'model' => $_POST['model'],
                'year' => $_POST['year'],
                'license_plate' => $_POST['license_plate'],
                'transmission' => $_POST['transmission'],
                'daily_rate' => $_POST['daily_rate'],
                'photo' => $photoPath,
            ];
            $this->carModel->create($data);
            header('Location: /irna_site/public/cars');
            exit;
        }
        require_once __DIR__ . '/../../templates/cars/create.php';
    }

    public function edit($id)
    {
        $car = $this->carModel->findById($id);
        if (!$car) {
            http_response_code(404);
            echo "Car not found";
            return;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $photoPath = $car['photo'];
            if (isset($_FILES['photo']) && $_FILES['photo']['error'] === UPLOAD_ERR_OK) {
                $photoPath = $this->handlePhotoUpload();
                // Optionally delete old photo
                if ($car['photo']) {
                    unlink(__DIR__ . '/../../public/' . $car['photo']);
                }
            }

            $data = [
                'brand' => $_POST['brand'],
                'model' => $_POST['model'],
                'year' => $_POST['year'],
                'license_plate' => $_POST['license_plate'],
                'transmission' => $_POST['transmission'],
                'daily_rate' => $_POST['daily_rate'],
                'status' => $_POST['status'],
                'photo' => $photoPath
            ];
            $this->carModel->update($id, $data);
            header('Location: /irna_site/public/cars');
            exit;
        }

        require_once __DIR__ . '/../../templates/cars/edit.php';
    }

    public function delete($id)
    {
        $car = $this->carModel->findById($id);
        if ($car && $car['photo']) {
            unlink(__DIR__ . '/../../public/' . $car['photo']);
        }
        $this->carModel->delete($id);
        header('Location: /irna_site/public/cars');
        exit;
    }

    private function handlePhotoUpload(): ?string
    {
        if (isset($_FILES['photo']) && $_FILES['photo']['error'] === UPLOAD_ERR_OK) {
            $uploadDir = __DIR__ . '/../../public/uploads/cars/';
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0777, true);
            }
            $filename = uniqid('car_') . '.' . pathinfo($_FILES['photo']['name'], PATHINFO_EXTENSION);
            $uploadFile = $uploadDir . $filename;

            if (move_uploaded_file($_FILES['photo']['tmp_name'], $uploadFile)) {
                return 'uploads/cars/' . $filename;
            }
        }
        return null;
    }
}