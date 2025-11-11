<?php

namespace App\Controllers;

use App\Models\Transaction;
use App\Models\Car;
use App\Auth;

class TransactionController
{
    private Transaction $transactionModel;
    private Car $carModel;

    public function __construct()
    {
        $this->transactionModel = new Transaction();
        $this->carModel = new Car();
    }

    public function index()
    {
        $transactions = $this->transactionModel->findAll();
        require_once __DIR__ . '/../../templates/transactions/index.php';
    }

    public function history()
    {
        $userId = $_SESSION['user']['id'];
        $transactions = $this->transactionModel->findByUserId($userId);
        require_once __DIR__ . '/../../templates/transactions/history.php';
    }

    public function rent($carId)
    {
        $car = $this->carModel->findById($carId);
        if (!$car || $car['status'] !== 'available') {
            // Redirect or show error
            header('Location: /irna_site/public/dashboard/member');
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $startDate = $_POST['start_date'];
            $endDate = $_POST['end_date'];
            
            $start = new \DateTime($startDate);
            $end = new \DateTime($endDate);
            $days = $end->diff($start)->days + 1;
            $totalPrice = $days * $car['daily_rate'];

            $data = [
                'user_id' => $_SESSION['user']['id'],
                'car_id' => $carId,
                'start_date' => $startDate,
                'end_date' => $endDate,
                'total_price' => $totalPrice,
            ];

            $transactionId = $this->transactionModel->create($data);
            if ($transactionId) {
                $this->carModel->update($carId, ['status' => 'rented'] + $car);
                header('Location: /irna_site/public/transactions/payment/' . $transactionId);
                exit;
            }
        }

        require_once __DIR__ . '/../../templates/transactions/rent.php';
    }

    public function payment($transactionId)
    {
        $transaction = $this->transactionModel->findById($transactionId);
        $car = $this->carModel->findById($transaction['car_id']);

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $filePath = $this->handlePaymentProofUpload();
            if ($filePath) {
                $this->transactionModel->uploadPaymentProof($transactionId, $filePath);
                header('Location: /irna_site/public/transactions/history');
                exit;
            }
        }

        require_once __DIR__ . '/../../templates/transactions/payment.php';
    }

    public function verifyPayment($transactionId)
    {
        $this->transactionModel->updateStatus($transactionId, 'confirmed');
        // Car status is already 'rented', no change needed here
        header('Location: /irna_site/public/transactions');
        exit;
    }

    public function verifyReturn($transactionId)
    {
        $transaction = $this->transactionModel->findById($transactionId);
        $this->transactionModel->updateStatus($transactionId, 'completed');
        $this->carModel->update($transaction['car_id'], ['status' => 'available'] + $this->carModel->findById($transaction['car_id']));
        header('Location: /irna_site/public/transactions');
        exit;
    }

    private function handlePaymentProofUpload(): ?string
    {
        if (isset($_FILES['payment_proof']) && $_FILES['payment_proof']['error'] === UPLOAD_ERR_OK) {
            $uploadDir = __DIR__ . '/../../public/uploads/payments/';
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0777, true);
            }
            $filename = uniqid('payment_') . '.' . pathinfo($_FILES['payment_proof']['name'], PATHINFO_EXTENSION);
            $uploadFile = $uploadDir . $filename;

            if (move_uploaded_file($_FILES['payment_proof']['tmp_name'], $uploadFile)) {
                return 'uploads/payments/' . $filename;
            }
        }
        return null;
    }
}