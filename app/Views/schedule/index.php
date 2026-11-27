<?php require ROOT_PATH . '/app/Views/layouts/header.php'; ?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0">Danh sách lịch trực phòng máy</h4>
    <a href="<?= htmlspecialchars(BASE_URL) ?>/schedule/create" class="btn btn-primary">
        + Phân công lịch trực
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
                    <th class="text-nowrap">Ngày trực</th>
                    <th>Phòng máy</th>
                    <th class="text-nowrap">Ca trực</th>
                    <th>Người trực</th>
                    <th class="text-nowrap">Trạng thái</th>
                    <th>Ghi chú</th>
                    <th class="text-end text-nowrap">Thao tác</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($schedules)): ?>
                    <?php foreach ($schedules as $i => $sc): ?>
                        <?php
                            $isDone = (($sc['trang_thai'] ?? 'chua_truc') === 'hoan_thanh');
                            $startTime = substr((string) ($sc['gio_bat_dau'] ?? ''), 0, 5);
                            $endTime   = substr((string) ($sc['gio_ket_thuc'] ?? ''), 0, 5);
                        ?>
                        <tr>
                            <td><?= $i + 1 ?></td>
                            <td class="text-nowrap"><?= htmlspecialchars((string) $sc['ngay_truc']) ?></td>
                            <td>
                                <span class="fw-semibold"><?= htmlspecialchars((string) $sc['ma_phong']) ?></span>
                                - <?= htmlspecialchars((string) $sc['ten_phong']) ?>
                            </td>
                            <td class="text-nowrap">
                                <?= htmlspecialchars((string) $sc['ten_ca']) ?>
                                <small class="text-muted">(<?= htmlspecialchars($startTime) ?> - <?= htmlspecialchars($endTime) ?>)</small>
                            </td>
                          <td><?= htmlspecialchars((string) ($sc['ho_ten'] ?? '')) ?></td>
                            <td class="text-nowrap">
                                <form action="<?= htmlspecialchars(BASE_URL) ?>/schedule/toggleStatus/<?= (int) $sc['id'] ?>"
                                      method="POST" class="d-inline">
                                    <button type="submit"
                                            class="badge border-0 <?= $isDone ? 'text-bg-success' : 'text-bg-warning' ?>"
                                            title="Bấm để đổi trạng thái">
                                        <?= $isDone ? 'Hoàn thành' : 'Chưa trực' ?>
                                    </button>
                                </form>
                            </td>
                            <td><?= htmlspecialchars((string) ($sc['ghi_chu'] ?? '')) ?></td>
                            <td class="text-end text-nowrap">
                                <a href="<?= htmlspecialchars(BASE_URL) ?>/schedule/edit/<?= (int) $sc['id'] ?>"
                                   class="btn btn-sm btn-outline-secondary">Sửa</a>
                                <form action="<?= htmlspecialchars(BASE_URL) ?>/schedule/delete/<?= (int) $sc['id'] ?>"
                                      method="POST" class="d-inline"
                                      onsubmit="return confirm('Bạn có chắc muốn xóa lịch trực này?');">
                                    <button type="submit" class="btn btn-sm btn-outline-danger">Xóa</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="8" class="text-center text-muted py-4">Chưa có lịch trực nào được phân công.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require ROOT_PATH . '/app/Views/layouts/footer.php'; ?>