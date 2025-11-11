<?php
$pageTitle = "My Profile";
require dirname(__DIR__) . '/layouts/header.php';
?>

<div class="content-wrapper">
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>My Profile</h1>
                </div>
            </div>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-3">
                    <!-- Profile Image -->
                    <div class="card card-primary card-outline">
                        <div class="card-body box-profile">
                            <div class="text-center">
                          <img class="profile-user-img img-fluid img-circle"
                              src="<?= htmlspecialchars($userProfile['profile_photo'] ?? '/irna_site/public/assets/img/default-avatar.svg') ?>"
                              alt="User profile picture">
                            </div>
                            <h3 class="profile-username text-center"><?= htmlspecialchars($userProfile['full_name']) ?></h3>
                            <p class="text-muted text-center"><?= ucfirst(htmlspecialchars($userProfile['role'])) ?></p>
                        </div>
                    </div>
                </div>

                <div class="col-md-9">
                    <div class="card">
                        <div class="card-header p-2">
                            <ul class="nav nav-pills">
                                <li class="nav-item">
                                    <a class="nav-link active" href="#profile" data-toggle="tab">Profile Details</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" href="#password" data-toggle="tab">Change Password</a>
                                </li>
                            </ul>
                        </div>
                        <div class="card-body">
                            <div class="tab-content">
                                <div class="active tab-pane" id="profile">
                                    <form class="form-horizontal" action="/irna_site/public/profile/update" method="post" enctype="multipart/form-data">
                                        <div class="form-group row">
                                            <label class="col-sm-2 col-form-label">Email</label>
                                            <div class="col-sm-10">
                                                <input type="email" class="form-control" value="<?= htmlspecialchars($userProfile['email']) ?>" readonly>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label class="col-sm-2 col-form-label">Full Name</label>
                                            <div class="col-sm-10">
                                                <input type="text" class="form-control" name="full_name" value="<?= htmlspecialchars($userProfile['full_name']) ?>" required>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label class="col-sm-2 col-form-label">Phone</label>
                                            <div class="col-sm-10">
                                                <input type="tel" class="form-control" name="phone_number" value="<?= htmlspecialchars($userProfile['phone_number'] ?? '') ?>">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label class="col-sm-2 col-form-label">Address</label>
                                            <div class="col-sm-10">
                                                <textarea class="form-control" name="address" rows="3"><?= htmlspecialchars($userProfile['address'] ?? '') ?></textarea>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label class="col-sm-2 col-form-label">Profile Photo</label>
                                            <div class="col-sm-10">
                                                <input type="file" class="form-control" name="profile_photo" accept="image/*">
                                                <small class="form-text text-muted">Max file size: 5MB. Allowed formats: JPG, PNG, GIF</small>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <div class="offset-sm-2 col-sm-10">
                                                <button type="submit" class="btn btn-primary">Update Profile</button>
                                            </div>
                                        </div>
                                    </form>
                                </div>

                                <div class="tab-pane" id="password">
                                    <form class="form-horizontal" action="/irna_site/public/profile/change-password" method="post">
                                        <div class="form-group row">
                                            <label class="col-sm-3 col-form-label">Current Password</label>
                                            <div class="col-sm-9">
                                                <input type="password" class="form-control" name="current_password" required>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label class="col-sm-3 col-form-label">New Password</label>
                                            <div class="col-sm-9">
                                                <input type="password" class="form-control" name="new_password" required minlength="8">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label class="col-sm-3 col-form-label">Confirm Password</label>
                                            <div class="col-sm-9">
                                                <input type="password" class="form-control" name="confirm_password" required minlength="8">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <div class="offset-sm-3 col-sm-9">
                                                <button type="submit" class="btn btn-danger">Change Password</button>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Profile update form submission
    const profileForm = document.querySelector('#profile form');
    profileForm.addEventListener('submit', async function(e) {
        e.preventDefault();
        const formData = new FormData(this);
        
        try {
            const response = await fetch(this.action, {
                method: 'POST',
                body: formData
            });
            const result = await response.json();
            
            if (result.success) {
                toastr.success(result.message);
                if (result.photo_url) {
                    document.querySelector('.profile-user-img').src = result.photo_url;
                }
            } else {
                toastr.error(result.message);
            }
        } catch (error) {
            toastr.error('An error occurred. Please try again.');
        }
    });

    // Password change form submission
    const passwordForm = document.querySelector('#password form');
    passwordForm.addEventListener('submit', async function(e) {
        e.preventDefault();
        const formData = new FormData(this);
        
        try {
            const response = await fetch(this.action, {
                method: 'POST',
                body: formData
            });
            const result = await response.json();
            
            if (result.success) {
                toastr.success(result.message);
                this.reset();
            } else {
                toastr.error(result.message);
            }
        } catch (error) {
            toastr.error('An error occurred. Please try again.');
        }
    });
});
</script>

<?php require dirname(__DIR__) . '/layouts/footer.php'; ?>