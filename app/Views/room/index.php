<?php require_once __DIR__ . '/../layouts/header.php'; ?>
<?php
$currentUser = $_SESSION['user'] ?? null;
$isAdmin     = ($currentUser['vai_tro'] ?? '') === 'admin';
?>

<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="h4 mb-0">Danh sách phòng máy</h2>

        <?php if ($isAdmin): ?>
            <a href="<?= BASE_URL ?>/room/create" class="btn btn-primary">
                + Thêm phòng máy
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
                        <th>Mã phòng</th>
                        <th>Tên phòng</th>
                        <th>Số máy</th>
                        <th>Vị trí</th>
                        <th>Trạng thái</th>
                        <?php if ($isAdmin): ?>
                            <th class="text-end">Thao tác</th>
                        <?php endif; ?>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($rooms)): ?>
                        <tr>
                            <td colspan="<?= $isAdmin ? '7' : '6' ?>" class="text-center text-muted py-4">
                                Chưa có dữ liệu phòng máy.
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($rooms as $index => $room): ?>
                            <tr>
                                <td><?= $index + 1 ?></td>
                                <td><strong><?= htmlspecialchars((string) ($room['ma_phong'] ?? ''), ENT_QUOTES, 'UTF-8') ?></strong></td>
                                <td><?= htmlspecialchars((string) ($room['ten_phong'] ?? ''), ENT_QUOTES, 'UTF-8') ?></td>
                                <td><?= (int) ($room['so_may'] ?? 0) ?></td>
                                <td><?= htmlspecialchars((string) ($room['vi_tri'] ?? ''), ENT_QUOTES, 'UTF-8') ?></td>
                                <td>
                                    <?php
                                    $status = (string) ($room['trang_thai'] ?? 'hoat_dong');
                                    $badgeClass = $status === 'hoat_dong' ? 'bg-success' : ($status === 'bao_tri' ? 'bg-warning text-dark' : 'bg-secondary');
                                    $statusText = $status === 'hoat_dong' ? 'Hoạt động' : ($status === 'bao_tri' ? 'Bảo trì' : 'Ngừng hoạt động');
                                    ?>
                                    <span class="badge <?= $badgeClass ?>"><?= $statusText ?></span>
                                </td>

                                <?php if ($isAdmin): ?>
                                    <td class="text-end text-nowrap">
                                        <a href="<?= BASE_URL ?>/room/edit/<?= (int) $room['id'] ?>" class="btn btn-sm btn-warning">
                                            Sửa
                                        </a>
                                        <form action="<?= BASE_URL ?>/room/delete/<?= (int) $room['id'] ?>" method="POST" class="d-inline" onsubmit="return confirm('Bạn có chắc muốn xóa phòng máy này?');">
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