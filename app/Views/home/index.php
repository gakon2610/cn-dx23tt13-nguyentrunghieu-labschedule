<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($title) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand fw-semibold" href="<?= htmlspecialchars(BASE_URL) ?>/home/index">
            LabSchedule MVC
        </a>
        <span class="navbar-text text-info small">
            <?= htmlspecialchars($dbStatus) ?>
        </span>
    </div>
</nav>

<main class="container py-4">
    <div class="row g-3 mb-4">
        <div class="col-6 col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="text-muted small">Nhân sự / Tài khoản</div>
                    <div class="fs-3 fw-bold text-primary"><?= (int) $stats['users'] ?></div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="text-muted small">Phòng máy</div>
                    <div class="fs-3 fw-bold text-success"><?= (int) $stats['rooms'] ?></div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="text-muted small">Ca trực</div>
                    <div class="fs-3 fw-bold text-warning"><?= (int) $stats['shifts'] ?></div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="text-muted small">Lịch trực</div>
                    <div class="fs-3 fw-bold text-danger"><?= (int) $stats['schedules'] ?></div>
                </div>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white py-3">
            <h5 class="mb-0">Danh sách lịch trực mẫu từ Database</h5>
        </div>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Ngày trực</th>
                        <th>Phòng máy</th>
                        <th>Ca trực</th>
                        <th>Người trực</th>
                        <th>Trạng thái</th>
                        <th>Ghi chú</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($schedules)): ?>
                        <?php foreach ($schedules as $i => $row): ?>
                            <tr>
                                <td><?= $i + 1 ?></td>
                                <td><?= htmlspecialchars($row['ngay_truc']) ?></td>
                                <td>
                                    <strong><?= htmlspecialchars($row['ma_phong']) ?></strong> -
                                    <?= htmlspecialchars($row['ten_phong']) ?>
                                </td>
                                <td>
                                    <?= htmlspecialchars($row['ten_ca']) ?>
                                    <span class="text-muted small">
                                        (<?= htmlspecialchars(substr($row['gio_bat_dau'], 0, 5)) ?> -
                                        <?= htmlspecialchars(substr($row['gio_ket_thuc'], 0, 5)) ?>)
                                    </span>
                                </td>
                                <td><?= htmlspecialchars($row['nguoi_truc']) ?></td>
                                <td>
                                    <?php if ($row['trang_thai'] === 'hoan_thanh'): ?>
                                        <span class="badge text-bg-success">Hoàn thành</span>
                                    <?php else: ?>
                                        <span class="badge text-bg-secondary">Chưa trực</span>
                                    <?php endif; ?>
                                </td>
                                <td><?= htmlspecialchars($row['ghi_chu'] ?? '-') ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">Chưa có dữ liệu lịch trực.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</main>
</body>
</html>