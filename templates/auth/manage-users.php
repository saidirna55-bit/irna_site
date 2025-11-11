<?php
$pageTitle = 'User Management';
require dirname(__DIR__) . '/layouts/header.php';

// Get all users except current user
$users = $auth->getAllUsers();
?>

<div class="content-wrapper">
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">User Management</h1>
                </div>
            </div>
        </div>
    </div>

    <section class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">All Users</h3>
                        </div>
                        <div class="card-body table-responsive p-0">
                            <table class="table table-hover text-nowrap">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Name</th>
                                        <th>Email</th>
                                        <th>Role</th>
                                        <th>Status</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (!empty($users)): ?>
                                        <?php foreach ($users as $user): ?>
                                            <?php if ($user['id'] !== $currentUser['id']): ?>
                                            <tr>
                                                <td><?= htmlspecialchars($user['id']) ?></td>
                                                <td><?= htmlspecialchars($user['full_name']) ?></td>
                                                <td><?= htmlspecialchars($user['email']) ?></td>
                                                <td>
                                                    <span class="badge badge-<?= $user['role'] === 'admin' ? 'success' : 'info' ?>">
                                                        <?= ucfirst(htmlspecialchars($user['role'])) ?>
                                                    </span>
                                                </td>
                                                <td>
                                                    <span class="badge badge-<?= $user['is_verified'] ? 'success' : 'warning' ?>">
                                                        <?= $user['is_verified'] ? 'Verified' : 'Unverified' ?>
                                                    </span>
                                                </td>
                                                <td>
                                                    <div class="btn-group">
                                                        <?php if ($user['role'] !== 'admin'): ?>
                                                        <button type="button" 
                                                                class="btn btn-sm btn-success change-role" 
                                                                data-user-id="<?= $user['id'] ?>" 
                                                                data-new-role="admin">
                                                            Make Admin
                                                        </button>
                                                        <?php else: ?>
                                                        <button type="button" 
                                                                class="btn btn-sm btn-warning change-role" 
                                                                data-user-id="<?= $user['id'] ?>" 
                                                                data-new-role="member">
                                                            Remove Admin
                                                        </button>
                                                        <?php endif; ?>
                                                    </div>
                                                </td>
                                            </tr>
                                            <?php endif; ?>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <tr>
                                            <td colspan="6" class="text-center">No users found</td>
                                        </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const changeRoleButtons = document.querySelectorAll('.change-role');
    
    changeRoleButtons.forEach(button => {
        button.addEventListener('click', async function() {
            const userId = this.getAttribute('data-user-id');
            const newRole = this.getAttribute('data-new-role');
            
            if (confirm(`Are you sure you want to change this user's role to ${newRole}?`)) {
                try {
                    const response = await fetch('/irna_site/public/users/change-role', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/x-www-form-urlencoded',
                        },
                        body: `user_id=${userId}&role=${newRole}`
                    });
                    
                    const result = await response.json();
                    
                    if (result.success) {
                        toastr.success(result.message);
                        // Reload page to show updated roles
                        window.location.reload();
                    } else {
                        toastr.error(result.message);
                    }
                } catch (error) {
                    toastr.error('An error occurred while changing the role');
                }
            }
        });
    });
});
</script>

<?php require dirname(__DIR__) . '/layouts/footer.php'; ?>