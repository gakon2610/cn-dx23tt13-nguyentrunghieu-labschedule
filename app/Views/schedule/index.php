<?php require_once __DIR__ . '/../layouts/header.php'; ?>
<?php
$currentUser   = $_SESSION['user'] ?? null;
$isAdmin       = ($currentUser['vai_tro'] ?? '') === 'admin';
$currentUserId = (int) ($currentUser['id'] ?? 0);

$flash = $_SESSION['flash'] ?? null;
if ($flash !== null) {
    unset($_SESSION['flash']);
}
?>

<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="h4 mb-0">Danh sách lịch trực phòng máy</h2>

        <?php if ($isAdmin): ?>
            <a href="<?= BASE_URL ?>/schedule/create" class="btn btn-primary">
                + Phân công lịch trực
            </a>
        <?php endif; ?>
    </div>

    <?php if (!empty($flash)): ?>
        <div class="alert alert-<?= htmlspecialchars((string) ($flash['type'] ?? 'info'), ENT_QUOTES, 'UTF-8') ?> alert-dismissible fade show" role="alert">
            <?= htmlspecialchars((string) ($flash['message'] ?? ''), ENT_QUOTES, 'UTF-8') ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <?php if (!empty($message)): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <?= htmlspecialchars((string) $message, ENT_QUOTES, 'UTF-8') ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <?php if (!empty($error)): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <?= htmlspecialchars((string) $error, ENT_QUOTES, 'UTF-8') ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <div class="card shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Ngày trực</th>
                        <th>Phòng máy</th>
                        <th>Ca trực</th>
                        <th>Nhân sự trực</th>
                        <th>Trạng thái</th>
                        <th>Ghi chú</th>
                        <th class="text-end">Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($schedules)): ?>
                        <tr>
                            <td colspan="8" class="text-center text-muted py-4">
                                Chưa có lịch trực nào được phân công.
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($schedules as $index => $row): ?>
                            <?php
                            $isCompleted = ($row['trang_thai'] ?? '') === 'hoan_thanh';
                            $canToggle   = $isAdmin || ((int) ($row['user_id'] ?? 0) === $currentUserId);
                            ?>
                            <tr>
                                <td><?= $index + 1 ?></td>
<td><?= !empty($row['ngay_truc']) ? htmlspecialchars(date('d-m-Y', strtotime((string) $row['ngay_truc'])), ENT_QUOTES, 'UTF-8') : '' ?></td>                                <td><?= htmlspecialchars((string) ($row['ten_phong'] ?? $row['ma_phong'] ?? ''), ENT_QUOTES, 'UTF-8') ?></td>
                                <td><?= htmlspecialchars((string) ($row['ten_ca'] ?? ''), ENT_QUOTES, 'UTF-8') ?></td>
                                <td><?= htmlspecialchars((string) ($row['ho_ten'] ?? ''), ENT_QUOTES, 'UTF-8') ?></td>
                                <td>
                                    <?php if ($isCompleted): ?>
                                        <span class="badge bg-success">Hoàn thành</span>
                                    <?php else: ?>
                                        <span class="badge bg-secondary">Chưa trực</span>
                                    <?php endif; ?>
                                </td>
                                <td><?= htmlspecialchars((string) ($row['ghi_chu'] ?? ''), ENT_QUOTES, 'UTF-8') ?></td>
                                <td class="text-end text-nowrap">
                                    <?php if ($canToggle): ?>
                                        <form action="<?= BASE_URL ?>/schedule/toggleStatus/<?= (int) $row['id'] ?>" method="POST" class="d-inline">
                                            <button type="submit" class="btn btn-sm <?= $isCompleted ? 'btn-outline-secondary' : 'btn-outline-success' ?>">
                                                <?= $isCompleted ? 'Đặt lại chưa trực' : 'Xác nhận đã trực' ?>
                                            </button>
                                        </form>
                                    <?php endif; ?>

                                    <?php if ($isAdmin): ?>
                                        <a href="<?= BASE_URL ?>/schedule/edit/<?= (int) $row['id'] ?>" class="btn btn-sm btn-warning">
                                            Sửa
                                        </a>
                                        <form action="<?= BASE_URL ?>/schedule/delete/<?= (int) $row['id'] ?>" method="POST" class="d-inline" onsubmit="return confirm('Bạn có chắc muốn xóa lịch trực này?');">
                                            <button type="submit" class="btn btn-sm btn-danger">
                                                Xóa
                                            </button>
                                        </form>
                                    <?php endif; ?>

                                    <?php if (!$canToggle && !$isAdmin): ?>
                                        <span class="text-muted small">Chỉ xem</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php require_once __DIR__ . '/../layouts/footer.php'; ?>