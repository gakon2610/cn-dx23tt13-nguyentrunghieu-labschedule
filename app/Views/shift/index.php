<?php require_once __DIR__ . '/../layouts/header.php'; ?>
<?php
$currentUser = $_SESSION['user'] ?? null;
$isAdmin     = ($currentUser['vai_tro'] ?? '') === 'admin';
?>

<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="h4 mb-0">Danh sách ca trực</h2>

        <?php if ($isAdmin): ?>
            <a href="<?= BASE_URL ?>/shift/create" class="btn btn-primary">
                + Thêm ca trực
            </a>
        <?php endif; ?>
    </div>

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
                        <th>Mã ca</th>
                        <th>Tên ca</th>
                        <th>Giờ bắt đầu</th>
                        <th>Giờ kết thúc</th>
                        <th>Mô tả</th>
                        <?php if ($isAdmin): ?>
                            <th class="text-end">Thao tác</th>
                        <?php endif; ?>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($shifts)): ?>
                        <tr>
                            <td colspan="<?= $isAdmin ? '7' : '6' ?>" class="text-center text-muted py-4">
                                Chưa có dữ liệu ca trực.
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($shifts as $index => $shift): ?>
                            <tr>
                                <td><?= $index + 1 ?></td>
                                <td><strong><?= htmlspecialchars((string) ($shift['ma_ca'] ?? ''), ENT_QUOTES, 'UTF-8') ?></strong></td>
                                <td><?= htmlspecialchars((string) ($shift['ten_ca'] ?? ''), ENT_QUOTES, 'UTF-8') ?></td>
                                <td><?= htmlspecialchars((string) ($shift['gio_bat_dau'] ?? ''), ENT_QUOTES, 'UTF-8') ?></td>
                                <td><?= htmlspecialchars((string) ($shift['gio_ket_thuc'] ?? ''), ENT_QUOTES, 'UTF-8') ?></td>
                                <td><?= htmlspecialchars((string) ($shift['mo_ta'] ?? ''), ENT_QUOTES, 'UTF-8') ?></td>

                                <?php if ($isAdmin): ?>
                                    <td class="text-end text-nowrap">
                                        <a href="<?= BASE_URL ?>/shift/edit/<?= (int) $shift['id'] ?>" class="btn btn-sm btn-warning">
                                            Sửa
                                        </a>
                                        <form action="<?= BASE_URL ?>/shift/delete/<?= (int) $shift['id'] ?>" method="POST" class="d-inline" onsubmit="return confirm('Bạn có chắc muốn xóa ca trực này?');">
                                            <button type="submit" class="btn btn-sm btn-danger">
                                                Xóa
                                            </button>
                                        </form>
                                    </td>
                                <?php endif; ?>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php require_once __DIR__ . '/../layouts/footer.php'; ?>