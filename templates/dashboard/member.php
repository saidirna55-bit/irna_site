<?php
$pageTitle = 'Member Dashboard';
require dirname(__DIR__) . '/layouts/header.php';
?>

<div class="content-wrapper">
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">My Dashboard</h1>
                </div>
            </div>
        </div>
    </div>
    
    <div class="content-header">
        <div class="container-fluid">
            <h3 class="text-dark mb-4">Available Cars</h3>
            <div class="row">
                <?php foreach ($availableCars as $car) : ?>
                    <div class="col-md-4 mb-4">
                        <div class="card">
                            <img src="/irna_site/public/<?php echo htmlspecialchars($car['photo']); ?>" class="card-img-top" alt="Car Photo" style="height: 200px; object-fit: cover;">
                            <div class="card-body">
                                <h5 class="card-title"><?php echo htmlspecialchars($car['brand'] . ' ' . $car['model']); ?></h5>
                                <p class="card-text">
                                    Year: <?php echo htmlspecialchars($car['year']); ?><br>
                                    Transmission: <?php echo ucfirst(htmlspecialchars($car['transmission'])); ?><br>
                                    Rate: Rp <?php echo number_format($car['daily_rate'], 2); ?> / day
                                </p>
                                <a href="/irna_site/public/transactions/rent/<?php echo $car['id']; ?>" class="btn btn-primary">Rent Now</a>
                                <!-- Rating button can be added here later -->
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
    <section class="content">
        <div class="container-fluid">
            <!-- Profile Completion -->
            <div class="row">
                <div class="col-md-6">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">Profile Completion</h3>
                            <div class="card-tools">
                            <!-- Collapse Button -->
                            <button type="button" class="btn btn-tool" data-card-widget="collapse"><i class="fas fa-minus"></i></button>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="progress">
                                <div class="progress-bar bg-success" role="progressbar" 
                                     style="width: <?= $stats['profile_completion'] ?>%"
                                     aria-valuenow="<?= $stats['profile_completion'] ?>" 
                                     aria-valuemin="0" aria-valuemax="100">
                                    <?= $stats['profile_completion'] ?>%
                                </div>
                            </div>
                            <?php if ($stats['profile_completion'] < 100): ?>
                            <div class="mt-3">
                                <a href="/irna_site/public/profile" class="btn btn-primary">
                                    Complete Your Profile
                                </a>
                            </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            

            <!-- Recent Activities -->
            
                <div class="col-6">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">Recent Activities</h3>
                            <div class="card-tools">
                            <!-- Collapse Button -->
                            <button type="button" class="btn btn-tool" data-card-widget="collapse"><i class="fas fa-minus"></i></button>
                            </div>
                        </div>
                        <div class="card-body">
                            <?php if (empty($stats['recent_activities'])): ?>
                                <p class="text-center">No recent activities</p>
                            <?php else: ?>
                                <div class="timeline">
                                    <?php foreach ($stats['recent_activities'] as $activity): ?>
                                        <?php
                                            $type = $activity['type'] ?? '';
                                            $icon = $type === 'message' ? 'comments' : 'car';
                                            $createdAt = $activity['created_at'] ?? '';
                                            $title = $activity['title'] ?? 'No title';
                                            $description = $activity['description'] ?? '';
                                        ?>
                                        <div>
                                            <i class="fas fa-<?= htmlspecialchars($icon) ?> bg-blue"></i>
                                            <div class="timeline-item">
                                                <span class="time">
                                                    <i class="fas fa-clock"></i>
                                                    <?= htmlspecialchars((string) $createdAt) ?>
                                                </span>
                                                <h3 class="timeline-header">
                                                    <?= htmlspecialchars((string) $title) ?>
                                                </h3>
                                                <div class="timeline-body">
                                                    <?= htmlspecialchars((string) $description) ?>
                                                </div>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

<?php require dirname(__DIR__) . '/layouts/footer.php'; ?>