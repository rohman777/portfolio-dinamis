<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pilih Akses Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        body { background-color: #f8f9fa; }
        .card-choice { transition: transform 0.3s; cursor: pointer; }
        .card-choice:hover { transform: translateY(-10px); }
    </style>
</head>
<body>
    <div class="container vh-100 d-flex flex-column justify-content-center align-items-center">
        <h2 class="mb-5 fw-bold text-primary">Login Sebagai Apa?</h2>
        
        <div class="row w-100 justify-content-center">
            <div class="col-md-4 mb-3">
                <div class="card card-choice shadow border-0 text-center p-4" onclick="location.href='login_user.php'">
                    <div class="card-body">
                        <i class="bi bi-people-fill text-success" style="font-size: 4rem;"></i>
                        <h4 class="card-title mt-3">User / Pengunjung</h4>
                        <p class="text-muted small">Login untuk memberikan komentar di project.</p>
                        <a href="users/login_users.php" class="btn btn-success w-100">Masuk User</a>
                    </div>
                </div>
            </div>

            <div class="col-md-4 mb-3">
                <div class="card card-choice shadow border-0 text-center p-4" onclick="location.href='login_admin.php'">
                    <div class="card-body">
                        <i class="bi bi-person-badge-fill text-danger" style="font-size: 4rem;"></i>
                        <h4 class="card-title mt-3">Administrator</h4>
                        <p class="text-muted small">Kelola data, edit project, dan hapus komentar.</p>
                        <a href="admin/login_admin.php" class="btn btn-danger w-100">Masuk Admin</a>
                    </div>
                </div>
            </div>
        </div>

        <div class="mt-4">
            <a href="index.php" class="text-decoration-none text-secondary">Kembali</a>
        </div>
    </div>
</body>
</html>