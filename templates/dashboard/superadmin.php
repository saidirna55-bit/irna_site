<?php
$pageTitle = 'Superadmin Dashboard';
require dirname(__DIR__) . '/layouts/header.php';
?>

<div class="content-wrapper">
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">Superadmin Dashboard</h1>
                </div>
            </div>
        </div>
    </div>

    <section class="content">
        <div class="container-fluid">
            <!-- Info boxes -->
            <div class="row">
                <div class="col-12 col-sm-6 col-md-4">
                    <div class="info-box">
                        <span class="info-box-icon bg-info"><i class="fas fa-users"></i></span>
                        <div class="info-box-content">
                            <span class="info-box-text">Total Users</span>
                            <span class="info-box-number"><?= $stats['total_users'] ?></span>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-sm-6 col-md-4">
                    <div class="info-box">
                        <span class="info-box-icon bg-success"><i class="fas fa-user-shield"></i></span>
                        <div class="info-box-content">
                            <span class="info-box-text">Admins</span>
                            <span class="info-box-number"><?= $stats['total_admins'] ?></span>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-sm-6 col-md-4">
                    <div class="info-box">
                        <span class="info-box-icon bg-warning"><i class="fas fa-user-friends"></i></span>
                        <div class="info-box-content">
                            <span class="info-box-text">Members</span>
                            <span class="info-box-number"><?= $stats['total_members'] ?></span>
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
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (empty($stats['recent_transactions'])): ?>
                                    <tr>
                                        <td colspan="5" class="text-center">No transactions yet</td>
                                    </tr>
                                    <?php else: ?>
                                        <?php foreach ($stats['recent_transactions'] as $transaction): ?>
                                        <tr>
                                            <td><?= htmlspecialchars($transaction['id']) ?></td>
                                            <td><?= htmlspecialchars($transaction['full_name']) ?></td>
                                            <td><?= htmlspecialchars($transaction['car_id']) ?></td>
                                            <td><?= htmlspecialchars($transaction['date']) ?></td>
                                            <td>
                                                <span class="badge badge-<?= $transaction['status'] === 'completed' ? 'success' : 'warning' ?>">
                                                    <?= ucfirst(htmlspecialchars($transaction['status'])) ?>
                                                </span>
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
        </div>
    </section>
    <section class="content">
        <div class="container-fluid">
            <!-- Info boxes -->
            <div class="row">
                <div class="col-12 col-sm-6 col-md-4">
                    <div class="info-box">
                        <span class="info-box-icon bg-info"><i class="fas fa-car"></i></span>
                        <div class="info-box-content">
                            <span class="info-box-text">Available Cars</span>
                            <span class="info-box-number"><?php echo $carStatusCounts['available'] ?? 0; ?></span>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-sm-6 col-md-4">
                    <div class="info-box">
                        <span class="info-box-icon bg-warning"><i class="fas fa-key"></i></span>
                        <div class="info-box-content">
                            <span class="info-box-text">Rented Cars</span>
                            <span class="info-box-number"><?php echo $carStatusCounts['rented'] ?? 0; ?></span>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-sm-6 col-md-4">
                    <div class="info-box">
                        <span class="info-box-icon bg-danger"><i class="fas fa-tools"></i></span>
                        <div class="info-box-content">
                            <span class="info-box-text">Maintenance</span>
                            <span class="info-box-number"><?php echo $carStatusCounts['maintenance'] ?? 0; ?></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

<?php require dirname(__DIR__) . '/layouts/footer.php'; ?>