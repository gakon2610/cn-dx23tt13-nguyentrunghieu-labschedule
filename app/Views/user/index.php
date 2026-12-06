<?php require ROOT_PATH . '/app/Views/layouts/header.php'; ?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0">Danh sách nhân sự trực</h4>
    <a href="<?= htmlspecialchars(BASE_URL) ?>/user/create" class="btn btn-primary">+ Thêm nhân sự</a>
</div>

<?php if (!empty($flash)): ?>
    <div class="alert alert-<?= htmlspecialchars((string) ($flash['type'] ?? 'info'), ENT_QUOTES, 'UTF-8') ?> alert-dismissible fade show" role="alert">
        <?= htmlspecialchars((string) ($flash['message'] ?? ''), ENT_QUOTES, 'UTF-8') ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<div class="card border-0 shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>#</th>
                    <th class="text-nowrap">Mã NS</th>
                    <th>Họ tên</th>
                    <th>Email</th>
                    <th class="text-nowrap">Vai trò</th>
                    <th class="text-nowrap">Trạng thái</th>
                    <th class="text-end text-nowrap">Thao tác</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($users)): ?>
                    <?php foreach ($users as $index => $u): ?>
                        <?php
                        $role = (string) ($u['vai_tro'] ?? 'staff');
                        $status = (int) ($u['trang_thai'] ?? 1);
                        $isSelf = ((int) $u['id'] === (int) ($_SESSION['user']['id'] ?? 0));
                        ?>
                        <tr>
                            <td><?= $index + 1 ?></td>
                            <td class="text-nowrap fw-semibold"><?= htmlspecialchars((string) ($u['ma_nguoi_dung'] ?? ''), ENT_QUOTES, 'UTF-8') ?></td>
                            <td>
                                <?= htmlspecialchars((string) ($u['ho_ten'] ?? ''), ENT_QUOTES, 'UTF-8') ?>
                                <?php if ($isSelf): ?>
                                    <span class="badge text-bg-light border ms-1">Bạn</span>
                                <?php endif; ?>
                            </td>
                            <td><?= htmlspecialchars((string) ($u['email'] ?? ''), ENT_QUOTES, 'UTF-8') ?></td>
                            <td class="text-nowrap">
                                <span class="badge <?= $role === 'admin' ? 'text-bg-danger' : 'text-bg-secondary' ?>">
                                    <?= $role === 'admin' ? 'Admin' : 'Staff' ?>
                                </span>
                            </td>
                            <td class="text-nowrap">
                                <span class="badge <?= $status === 1 ? 'text-bg-success' : 'text-bg-dark' ?>">
                                    <?= $status === 1 ? 'Hoạt động' : 'Tạm khóa' ?>
                                </span>
                            </td>
                            <td class="text-end text-nowrap">
                                <a href="<?= htmlspecialchars(BASE_URL) ?>/user/edit/<?= (int) $u['id'] ?>"
                                   class="btn btn-sm btn-outline-secondary">Sửa</a>
                                <?php if (!$isSelf): ?>
                                    <form action="<?= htmlspecialchars(BASE_URL) ?>/user/delete/<?= (int) $u['id'] ?>"
                                          method="POST" class="d-inline"
                                          onsubmit="return confirm('Xóa nhân sự này?');">
                                        <button type="submit" class="btn btn-sm btn-outline-danger">Xóa</button>
                                    </form>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="7" class="text-center text-muted py-4">Chưa có dữ liệu nhân sự.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require ROOT_PATH . '/app/Views/layouts/footer.php'; ?>