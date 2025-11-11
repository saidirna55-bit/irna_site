<?php
$pageTitle = "Edit Car";
require_once __DIR__ . '/../layouts/header.php';
?>

<div class="content-wrapper">
    <div class="content-header">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="text-dark mb-4">Edit Car</h3>
                            <div class="card-tools">
                            <!-- Collapse Button -->
                            <button type="button" class="btn btn-tool" data-card-widget="collapse"><i class="fas fa-minus"></i></button>
                            </div>
                        </div>
                            <div class="card-body">
                                <form action="/irna_site/public/cars/edit/<?php echo $car['id']; ?>" method="POST" enctype="multipart/form-data">
                                    <div class="mb-3">
                                        <label for="brand" class="form-label">Brand</label>
                                        <input type="text" class="form-control" id="brand" name="brand" value="<?php echo htmlspecialchars($car['brand']); ?>" required>
                                    </div>
                                    <div class="mb-3">
                                        <label for="model" class="form-label">Model</label>
                                        <input type="text" class="form-control" id="model" name="model" value="<?php echo htmlspecialchars($car['model']); ?>" required>
                                    </div>
                                    <div class="mb-3">
                                        <label for="year" class="form-label">Year</label>
                                        <input type="number" class="form-control" id="year" name="year" value="<?php echo htmlspecialchars($car['year']); ?>" required>
                                    </div>
                                    <div class="mb-3">
                                        <label for="license_plate" class="form-label">License Plate</label>
                                        <input type="text" class="form-control" id="license_plate" name="license_plate" value="<?php echo htmlspecialchars($car['license_plate']); ?>" required>
                                    </div>
                                    <div class="mb-3">
                                        <label for="transmission" class="form-label">Transmission</label>
                                        <select class="form-control" id="transmission" name="transmission" required>
                                            <option value="manual" <?php echo $car['transmission'] === 'manual' ? 'selected' : ''; ?>>Manual</option>
                                            <option value="automatic" <?php echo $car['transmission'] === 'automatic' ? 'selected' : ''; ?>>Automatic</option>
                                        </select>
                                    </div>
                                    <div class="mb-3">
                                        <label for="daily_rate" class="form-label">Daily Rate (IDR)</label>
                                        <input type="number" step="0.01" class="form-control" id="daily_rate" name="daily_rate" value="<?php echo htmlspecialchars($car['daily_rate']); ?>" required>
                                    </div>
                                    <div class="mb-3">
                                        <label for="status" class="form-label">Status</label>
                                        <select class="form-control" id="status" name="status" required>
                                            <option value="available" <?php echo $car['status'] === 'available' ? 'selected' : ''; ?>>Available</option>
                                            <option value="rented" <?php echo $car['status'] === 'rented' ? 'selected' : ''; ?>>Rented</option>
                                            <option value="maintenance" <?php echo $car['status'] === 'maintenance' ? 'selected' : ''; ?>>Maintenance</option>
                                        </select>
                                    </div>
                                    <div class="mb-3">
                                        <label for="photo" class="form-label">Current Photo</label>
                                        <div>
                                            <?php if ($car['photo']) : ?>
                                                <img src="/irna_site/public/<?php echo htmlspecialchars($car['photo']); ?>" alt="Car Photo" style="width: 150px; height: auto; margin-bottom: 10px;">
                                            <?php else : ?>
                                                <p>No photo available.</p>
                                            <?php endif; ?>
                                        </div>
                                        <label for="photo" class="form-label">Upload New Photo (optional)</label>
                                        <input type="file" class="form-control" id="photo" name="photo">
                                    </div>
                                    <button type="submit" class="btn btn-primary">Update Car</button>
                                </form>
                            </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>