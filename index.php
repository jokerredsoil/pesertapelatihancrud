<?php
include 'templates/header.php';

require_once 'data/connection.php'; 
?>

<main class="d-flex align-items-center justify-content-center" style="min-height: 75vh;">
    <div class="card shadow border-0 p-4" style="width: 100%; max-width: 400px;">
        <div class="card-body">
            <h3 class="card-title text-center mb-4 fw-bold text-primary">Login Admin</h3>
            
            <form action="login_aksi.php" method="post">
                <div class="mb-3">
                    <label for="username" class="form-label fw-semibold">Username</label>
                    <input type="text" class="form-control" id="username" name="username" placeholder="Masukkan username" required>
                </div>
                
                <div class="mb-3">
                    <label for="password" class="form-label fw-semibold">Password</label>
                    <input type="password" class="form-control" id="password" name="password" placeholder="Masukkan password" required>
                </div>
                
                <div class="mb-3 form-check">
                    <input type="checkbox" class="form-check-input" id="rememberMe">
                    <label class="form-check-label text-muted small" for="rememberMe">Ingatkan saya di perangkat ini</label>
                </div>
                
                <div class="d-grid gap-2 mt-4">
                    <button type="submit" name="submit" class="btn btn-primary fw-semibold">Masuk Sistem</button>
                </div>
            </form>
            
        </div>
    </div>
</main>

<?php
include 'templates/footer.php';
?>