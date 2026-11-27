<?php require ROOT_PATH . '/app/Views/layouts/header.php'; ?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0">Danh sách phòng máy tính</h4>
    <a href="<?= htmlspecialchars(BASE_URL) ?>/room/create" class="btn btn-primary">
        + Thêm phòng máy
    </a>
</div>

<?php if (!empty($message)): ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <?= htmlspecialchars($message) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<?php if (!empty($error)): ?>
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <?= htmlspecialchars($error) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<div class="card border-0 shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>#</th>
                    <th class="text-nowrap">Mã phòng</th>
                    <th>Tên phòng</th>
                    <th class="text-nowrap">Số máy</th>
                    <th>Vị trí</th>
                    <th class="text-nowrap">Trạng thái</th>
                    <th class="text-end text-nowrap">Thao tác</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($rooms)): ?>
                    <?php foreach ($rooms as $i => $room): ?>
                        <tr>
                            <td><?= $i + 1 ?></td>
                            <td class="text-nowrap fw-semibold"><?= htmlspecialchars($room['ma_phong']) ?></td>
                            <td><?= htmlspecialchars($room['ten_phong']) ?></td>
                            <td class="text-nowrap"><?= (int) $room['so_may'] ?> máy</td>
                            <td><?= htmlspecialchars($room['vi_tri'] ?? '-') ?></td>
                            <td class="text-nowrap">
                                <?php $st = $room['trang_thai'] ?? 'hoat_dong'; ?>
                                <?php if ($st === 'hoat_dong'): ?>
                                    <span class="badge text-bg-success">Hoạt động</span>
                                <?php elseif ($st === 'bao_tri'): ?>
                                    <span class="badge text-bg-warning">Bảo trì</span>
                                <?php else: ?>
                                    <span class="badge text-bg-secondary">Ngừng hoạt động</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-end text-nowrap">
                                <a href="<?= htmlspecialchars(BASE_URL) ?>/room/edit/<?= (int) $room['id'] ?>"
                                   class="btn btn-sm btn-outline-secondary">Sửa</a>
                                <form action="<?= htmlspecialchars(BASE_URL) ?>/room/delete/<?= (int) $room['id'] ?>"
                                      method="POST" class="d-inline"
                                      onsubmit="return confirm('Bạn có chắc muốn xóa phòng <?= htmlspecialchars($room['ma_phong']) ?>?');">
                                    <button type="submit" class="btn btn-sm btn-outline-danger">Xóa</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="7" class="text-center text-muted py-4">Chưa có phòng máy nào.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require ROOT_PATH . '/app/Views/layouts/footer.php'; ?>