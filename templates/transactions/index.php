<?php
$pageTitle = "Manage Transactions";
require_once __DIR__ . '/../layouts/header.php';
?>

<div class="content-wrapper">
    <div class="content-header">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="text-dark mb-4">Manage Transactions</h3>
                            <div class="card-tools">
                            <!-- Collapse Button -->
                            <button type="button" class="btn btn-tool" data-card-widget="collapse"><i class="fas fa-minus"></i></button>
                            </div>
                        </div>
                                <div class="card shadow">
                                    <div class="card-body">
                                        <div class="table-responsive">
                                            <table class="table">
                                                <thead>
                                                    <tr>
                                                <th>User</th>
                                                <th>Car</th>
                                                <th>Period</th>
                                                <th>Total Price</th>
                                                <th>Status</th>
                                                <th>Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach ($transactions as $tx) : ?>
                                                <tr>
                                                    <td><?php echo htmlspecialchars($tx['full_name']); ?></td>
                                                    <td><?php echo htmlspecialchars($tx['brand'] . ' ' . $tx['model']); ?></td>
                                                    <td><?php echo htmlspecialchars($tx['start_date'] . ' to ' . $tx['end_date']); ?></td>
                                                    <td>Rp <?php echo number_format($tx['total_price'], 2); ?></td>
                                                    <td><span class="badge bg-info"><?php echo htmlspecialchars($tx['status']); ?></span></td>
                                                    <td>
                                                        <?php if ($tx['status'] === 'pending_verification') : ?>
                                                            <a href="/irna_site/public/uploads/<?php echo htmlspecialchars($tx['payment_proof']); ?>" target="_blank">View Proof</a>
                                                            <form action="/irna_site/public/transactions/verify-payment/<?php echo $tx['id']; ?>" method="POST" style="display:inline;">
                                                                <button type="submit" class="btn btn-sm btn-success">Verify Payment</button>
                                                            </form>
                                                        <?php endif; ?>
                                                        <?php if ($tx['status'] === 'confirmed') : ?>
                                                            <form action="/irna_site/public/transactions/verify-return/<?php echo $tx['id']; ?>" method="POST" style="display:inline;">
                                                                <button type="submit" class="btn btn-sm btn-primary">Verify Return</button>
                                                            </form>
                                                        <?php endif; ?>
                                                    </td>
                                                </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>