<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Irna Rental Car</title>
    
    <!-- Bootstrap 4 -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.0/dist/css/bootstrap.min.css">
    <!-- AdminLTE 3 -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2.0/dist/css/adminlte.min.css">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <!-- Toastr -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">
    <!-- Custom Dark Neon Theme -->
    <link rel="stylesheet" href="<?= '/irna_site/public/assets/css/dark-neon.css' ?>">
</head>
<body class="hold-transition register-page dark-mode" style="min-height: 100vh;">
    <div class="register-box" style="width: 520px;">
        <div class="card card-outline card-primary">
            <div class="card-header text-center">
                <h1 class="h1"><i class="fas fa-car-side"></i><br>Irna Rental Car</h1>
            </div>
            <div class="card-body">
                <p class="login-box-msg">Daftar akun baru</p>

                <?php if (isset($_GET['error'])): ?>
                    <div class="alert alert-danger">
                        <?= htmlspecialchars($_GET['error']) ?>
                    </div>
                <?php endif; ?>

                <form action="<?= '/irna_site/public/register' ?>" method="post">
                    <div class="input-group mb-3">
                        <input type="text" class="form-control" name="full_name" placeholder="Nama Lengkap" required>
                        <div class="input-group-append">
                            <div class="input-group-text">
                                <span class="fas fa-user"></span>
                            </div>
                        </div>
                    </div>
                    <div class="input-group mb-3">
                        <input type="email" class="form-control" name="email" placeholder="Email" required>
                        <div class="input-group-append">
                            <div class="input-group-text">
                                <span class="fas fa-envelope"></span>
                            </div>
                        </div>
                    </div>
                    <div class="input-group mb-3">
                        <input type="password" class="form-control" name="password" 
                               placeholder="Password" required minlength="8"
                               pattern="(?=.*\d)(?=.*[a-z])(?=.*[A-Z]).{8,}"
                               title="Minimal 8 karakter, harus mengandung huruf besar, huruf kecil, dan angka">
                        <div class="input-group-append">
                            <div class="input-group-text">
                                <span class="fas fa-lock"></span>
                            </div>
                        </div>
                    </div>
                    <div class="input-group mb-3">
                        <input type="password" class="form-control" name="password_confirm" 
                               placeholder="Konfirmasi password" required>
                        <div class="input-group-append">
                            <div class="input-group-text">
                                <span class="fas fa-lock"></span>
                            </div>
                        </div>
                    </div>
                    <div class="input-group mb-3">
                        <input type="tel" class="form-control" name="phone_number" 
                               placeholder="Nomor Telepon"
                               pattern="[0-9]{10,13}"
                               title="Nomor telepon valid (10-13 digit)">
                        <div class="input-group-append">
                            <div class="input-group-text">
                                <span class="fas fa-phone"></span>
                            </div>
                        </div>
                    </div>
                    <div class="input-group mb-3">
                        <textarea class="form-control" name="address" 
                                  placeholder="Alamat Lengkap" rows="3"></textarea>
                        <div class="input-group-append">
                            <div class="input-group-text">
                                <span class="fas fa-map-marker-alt"></span>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-8">
                            <p class="mb-0">
                                Sudah punya akun? 
                                <a href="/irna_site/public/" class="text-center">Login disini</a>
                            </p>
                        </div>
                        <div class="col-4">
                            <button type="submit" class="btn btn-primary btn-block">Daftar</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <!-- Password requirements info -->
        <div class="mt-3 text-center">
            <small class="text-muted">
                Password harus mengandung minimal 8 karakter,<br>
                termasuk huruf besar, huruf kecil, dan angka
            </small>
        </div>
    </div>

    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <!-- Bootstrap 4 -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.0/dist/js/bootstrap.bundle.min.js"></script>
    <!-- AdminLTE App -->
    <script src="https://cdn.jsdelivr.net/npm/admin-lte@3.2.0/dist/js/adminlte.min.js"></script>
    <!-- Password validation -->
    <script>
    document.querySelector('form').addEventListener('submit', function(e) {
        const password = document.querySelector('input[name="password"]');
        const confirm = document.querySelector('input[name="password_confirm"]');
        
        if (password.value !== confirm.value) {
            e.preventDefault();
            alert('Password dan konfirmasi password harus sama!');
        }
    });
    </script>
</body>
</html>