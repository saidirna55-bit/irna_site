<?php
$pageTitle = "My Transaction History";
require_once __DIR__ . '/../layouts/header.php';
?>


<div class="content-wrapper">
    <div class="content-header">
        <div class="container-fluid">
            <h3 class="text-dark mb-4">My Transaction History</h3>
            <?php foreach ($transactions as $tx) : ?>
                <div class="card shadow mb-3">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-3">
                                <img src="/irna_site/public/<?php echo htmlspecialchars($tx['photo']); ?>" class="img-fluid rounded">
                            </div>
                            <div class="col-md-9">
                                <h5><?php echo htmlspecialchars($tx['brand'] . ' ' . $tx['model']); ?></h5>
                                <p>
                                    Period: <?php echo htmlspecialchars($tx['start_date'] . ' to ' . $tx['end_date']); ?><br>
                                    Total: Rp <?php echo number_format($tx['total_price'], 2); ?><br>
                                    Status: <span class="badge bg-info"><?php echo htmlspecialchars($tx['status']); ?></span>
                                </p>
                                <?php if ($tx['status'] === 'pending_payment') : ?>
                                    <a href="/irna_site/public/transactions/payment/<?php echo $tx['id']; ?>" class="btn btn-primary">Pay Now</a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>