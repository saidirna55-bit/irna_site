<?php
$pageTitle = "Manage Cars";
require_once __DIR__ . '/../layouts/header.php';
?>

<div class="content-wrapper">
    <div class="content-header">
        <div class="container-fluid">
            <div class="d-sm-flex justify-content-between align-items-center mb-4">
                <h3 class="text-dark mb-0">Manage Cars</h3>
                <a class="btn btn-primary btn-sm" role="button" href="/irna_site/public/cars/create">
                    <i class="fas fa-plus fa-sm text-white-50"></i>&nbsp;Add Car
                </a>
            </div>

            <div class="card shadow">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Photo</th>
                                    <th>Brand & Model</th>
                                    <th>License Plate</th>
                                    <th>Status</th>
                                    <th>Daily Rate</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($cars as $car) : ?>
                                    <tr>
                                        <td>
                                            <?php if ($car['photo']) : ?>
                                                <img src="/irna_site/public/<?php echo htmlspecialchars($car['photo']); ?>" alt="Car Photo" style="width: 100px; height: auto;">
                                            <?php else : ?>
                                                No Photo
                                            <?php endif; ?>
                                        </td>
                                        <td><?php echo htmlspecialchars($car['brand'] . ' ' . $car['model'] . ' (' . $car['year'] . ')'); ?></td>
                                        <td><?php echo htmlspecialchars($car['license_plate']); ?></td>
                                        <td><span class="badge bg-<?php echo $car['status'] === 'available' ? 'success' : ($car['status'] === 'rented' ? 'warning' : 'danger'); ?>"><?php echo ucfirst(htmlspecialchars($car['status'])); ?></span></td>
                                        <td>Rp <?php echo number_format($car['daily_rate'], 2); ?></td>
                                        <td>
                                            <a href="/irna_site/public/cars/edit/<?php echo $car['id']; ?>" class="btn btn-sm btn-info">Edit</a>
                                            <form action="/irna_site/public/cars/delete/<?php echo $car['id']; ?>" method="POST" style="display:inline-block;" onsubmit="return confirm('Are you sure?');">
                                                <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                                            </form>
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

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>