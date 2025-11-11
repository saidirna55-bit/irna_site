<?php
$pageTitle = "Payment";
require_once __DIR__ . '/../layouts/header.php';
?>

<div class="content-wrapper">
    <div class="content-header">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="text-dark mb-4">Payment for Transaction #<?php echo $transaction['id']; ?></h3>
                            <div class="card-tools">
                            <!-- Collapse Button -->
                            <button type="button" class="btn btn-tool" data-card-widget="collapse"><i class="fas fa-minus"></i></button>
                            </div>
                        </div>
                        <div class="card shadow">
                            <div class="card-body">
                                <h4>Car: <?php echo htmlspecialchars($car['brand'] . ' ' . $car['model']); ?></h4>
                                <p>Total Price: Rp <?php echo number_format($transaction['total_price'], 2); ?></p>
                                <hr>
                                <h5>Payment Instructions</h5>
                                <p>Please transfer the total amount to the following bank account:</p>
                                <p><strong>Bank Name:</strong> XYZ Bank</p>
                                <p><strong>Account Number:</strong> 123-456-7890</p>
                                <p><strong>Account Holder:</strong> Irna Site Admin</p>
                                <hr>
                                <form action="/irna_site/public/transactions/payment/<?php echo $transaction['id']; ?>" method="POST" enctype="multipart/form-data">
                                    <div class="mb-3">
                                        <label for="payment_proof" class="form-label">Upload Payment Proof</label>
                                        <input type="file" class="form-control" id="payment_proof" name="payment_proof" required>
                                    </div>
                                    <button type="submit" class="btn btn-primary">Submit Payment</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>