<?php
$pageTitle = 'Admin Dashboard';
require dirname(__DIR__) . '/layouts/header.php';
?>

<div class="content-wrapper">
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">Admin Dashboard</h1>
                </div>
            </div>
        </div>
    </div>

    <section class="content">
        <div class="container-fluid">
            <!-- Info boxes -->
            <div class="row">
                <div class="col-12 col-sm-6 col-md-6">
                    <div class="info-box">
                        <span class="info-box-icon bg-warning"><i class="fas fa-user-friends"></i></span>
                        <div class="info-box-content">
                            <span class="info-box-text">Total Members</span>
                            <span class="info-box-number"><?= $stats['total_members'] ?></span>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-sm-6 col-md-6">
                    <div class="info-box">
                        <span class="info-box-icon bg-info"><i class="fas fa-comments"></i></span>
                        <div class="info-box-content">
                            <span class="info-box-text">Unread Messages</span>
                            <span class="info-box-number"><?= $stats['unread_messages'] ?></span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Recent Transactions -->
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">Recent Transactions</h3>
                            <div class="card-tools">
                            <!-- Collapse Button -->
                            <button type="button" class="btn btn-tool" data-card-widget="collapse"><i class="fas fa-minus"></i></button>
                            </div>
                        </div>
                        <div class="card-body table-responsive p-0">
                            <table class="table table-hover text-nowrap">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Member</th>
                                        <th>Car</th>
                                        <th>Date</th>
                                        <th>Status</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (empty($stats['recent_transactions'])): ?>
                                    <tr>
                                        <td colspan="6" class="text-center">No transactions yet</td>
                                    </tr>
                                    <?php else: ?>
                                        <?php foreach ($stats['recent_transactions'] as $transaction): ?>
                                        <tr>
                                            <td><?= htmlspecialchars($transaction['id']) ?></td>
                                            <td><?= htmlspecialchars($transaction['member_name']) ?></td>
                                            <td><?= htmlspecialchars($transaction['car_name']) ?></td>
                                            <td><?= htmlspecialchars($transaction['date']) ?></td>
                                            <td>
                                                <span class="badge badge-<?= $transaction['status'] === 'completed' ? 'success' : 'warning' ?>">
                                                    <?= ucfirst(htmlspecialchars($transaction['status'])) ?>
                                                </span>
                                            </td>
                                            <td>
                                                <a href="/irna_site/public/transactions/<?= $transaction['id'] ?>" class="btn btn-sm btn-info">
                                                    <i class="fas fa-eye"></i> View
                                                </a>
                                            </td>
                                        </tr>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-6 col-xl-3 mb-4">
                    <div class="card shadow border-start-success py-2">
                        <div class="card-body">
                            <div class="row align-items-center no-gutters">
                                <div class="col me-2">
                                    <div class="text-uppercase text-success fw-bold text-xs mb-1"><span>Available Cars</span></div>
                                    <div class="text-dark fw-bold h5 mb-0"><span><?php echo $carStatusCounts['available'] ?? 0; ?></span></div>
                                </div>
                                <div class="col-auto"><i class="fas fa-car fa-2x text-gray-300"></i></div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-xl-3 mb-4">
                    <div class="card shadow border-start-warning py-2">
                        <div class="card-body">
                            <div class="row align-items-center no-gutters">
                                <div class="col me-2">
                                    <div class="text-uppercase text-warning fw-bold text-xs mb-1"><span>Rented Cars</span></div>
                                    <div class="text-dark fw-bold h5 mb-0"><span><?php echo $carStatusCounts['rented'] ?? 0; ?></span></div>
                                </div>
                                <div class="col-auto"><i class="fas fa-key fa-2x text-gray-300"></i></div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-xl-3 mb-4">
                    <div class="card shadow border-start-danger py-2">
                        <div class="card-body">
                            <div class="row align-items-center no-gutters">
                                <div class="col me-2">
                                    <div class="text-uppercase text-danger fw-bold text-xs mb-1"><span>Maintenance</span></div>
                                    <div class="text-dark fw-bold h5 mb-0"><span><?php echo $carStatusCounts['maintenance'] ?? 0; ?></span></div>
                                </div>
                                <div class="col-auto"><i class="fas fa-tools fa-2x text-gray-300"></i></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

<?php require dirname(__DIR__) . '/layouts/footer.php'; ?>