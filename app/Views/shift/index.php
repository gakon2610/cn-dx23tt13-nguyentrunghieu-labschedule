<?php require ROOT_PATH . '/app/Views/layouts/header.php'; ?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0">Danh sách ca trực</h4>
    <a href="<?= htmlspecialchars(BASE_URL) ?>/shift/create" class="btn btn-primary">
        + Thêm ca trực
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
                    <th>Tên ca trực</th>
                    <th class="text-nowrap">Giờ bắt đầu</th>
                    <th class="text-nowrap">Giờ kết thúc</th>
                    <th class="text-end text-nowrap">Thao tác</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($shifts)): ?>
                    <?php foreach ($shifts as $i => $shift): ?>
                        <tr>
                            <td><?= $i + 1 ?></td>
                            <td class="fw-semibold"><?= htmlspecialchars($shift['ten_ca']) ?></td>
                            <td class="text-nowrap"><?= htmlspecialchars(substr((string) $shift['gio_bat_dau'], 0, 5)) ?></td>
                            <td class="text-nowrap"><?= htmlspecialchars(substr((string) $shift['gio_ket_thuc'], 0, 5)) ?></td>
                            <td class="text-end text-nowrap">
                                <a href="<?= htmlspecialchars(BASE_URL) ?>/shift/edit/<?= (int) $shift['id'] ?>"
                                   class="btn btn-sm btn-outline-secondary">Sửa</a>
                                <form action="<?= htmlspecialchars(BASE_URL) ?>/shift/delete/<?= (int) $shift['id'] ?>"
                                      method="POST" class="d-inline"
                                      onsubmit="return confirm('Bạn có chắc muốn xóa ca trực <?= htmlspecialchars($shift['ten_ca']) ?>?');">
                                    <button type="submit" class="btn btn-sm btn-outline-danger">Xóa</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="5" class="text-center text-muted py-4">Chưa có ca trực nào.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require ROOT_PATH . '/app/Views/layouts/footer.php'; ?>