<?php require ROOT_PATH . '/app/Views/layouts/header.php'; ?>

<?php
$flash = $_SESSION['flash'] ?? null;
if ($flash !== null) {
    unset($_SESSION['flash']);
}
?>

<?php if (!empty($flash)): ?>
    <div class="alert alert-<?= htmlspecialchars((string) ($flash['type'] ?? 'info'), ENT_QUOTES, 'UTF-8') ?> alert-dismissible fade show mt-3" role="alert">
        <?= htmlspecialchars((string) ($flash['message'] ?? ''), ENT_QUOTES, 'UTF-8') ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
<?php endif; ?>
<?php if (!empty($dbStatus) && strpos($dbStatus, 'Không thể') === 0): ?>
    <div class="alert alert-warning mt-3"><?= htmlspecialchars($dbStatus, ENT_QUOTES, 'UTF-8') ?></div>
<?php endif; ?>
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
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Lịch trực phòng máy mới nhất</h5>
        <a href="<?= htmlspecialchars(BASE_URL) ?>/schedule/index" class="btn btn-sm btn-success">
            Quản lý lịch trực
        </a>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>#</th>
                    <th class="text-nowrap">Ngày trực</th>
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
                            <td class="text-nowrap"><?= !empty($row['ngay_truc']) ? htmlspecialchars(date('d/m/Y', strtotime((string) $row['ngay_truc'])), ENT_QUOTES, 'UTF-8') : '' ?></td>
                            <td>
                                <strong><?= htmlspecialchars($row['ma_phong']) ?></strong> -
                                <?= htmlspecialchars($row['ten_phong']) ?>
                            </td>
                            <td class="text-nowrap">
                                <?= htmlspecialchars($row['ten_ca']) ?>
                                <span class="text-muted small">
                                    (<?= htmlspecialchars(substr($row['gio_bat_dau'], 0, 5)) ?> -
                                    <?= htmlspecialchars(substr($row['gio_ket_thuc'], 0, 5)) ?>)
                                </span>
                            </td>
                           <td><?= htmlspecialchars((string) ($row['ho_ten'] ?? $row['nguoi_truc'] ?? ''), ENT_QUOTES, 'UTF-8') ?></td>
                            <td class="text-nowrap">
                                <?php if ($row['trang_thai'] === 'hoan_thanh'): ?>
                                    <span class="badge text-bg-success">Hoàn thành</span>
                                <?php elseif ($row['trang_thai'] === 'vang'): ?>
                                    <span class="badge text-bg-danger">Vắng</span>
                                <?php else: ?>
                                    <span class="badge text-bg-secondary">Chưa trực</span>
                                <?php endif; ?>
                            </td>
                            <td><?= htmlspecialchars(($row['ghi_chu'] ?? '') !== '' ? $row['ghi_chu'] : '-') ?></td>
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

<?php require ROOT_PATH . '/app/Views/layouts/footer.php'; ?>