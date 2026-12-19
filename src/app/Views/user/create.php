<?php require ROOT_PATH . '/app/Views/layouts/header.php'; ?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0">Thêm nhân sự trực</h4>
    <a href="<?= htmlspecialchars(BASE_URL) ?>/user/index" class="btn btn-outline-secondary">Quay lại</a>
</div>

<?php if (!empty($errors)): ?>
    <div class="alert alert-danger">
        <ul class="mb-0">
            <?php foreach ($errors as $err): ?>
                <li><?= htmlspecialchars((string) $err, ENT_QUOTES, 'UTF-8') ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<div class="card border-0 shadow-sm">
    <div class="card-body">
        <form action="<?= htmlspecialchars(BASE_URL) ?>/user/store" method="POST">
            <div class="row">
                <div class="col-md-4 mb-3">
                    <label class="form-label">Mã người dùng <span class="text-danger">*</span></label>
                    <input type="text" name="ma_nguoi_dung" class="form-control" placeholder="VD: NV04"
                           value="<?= htmlspecialchars((string) ($old['ma_nguoi_dung'] ?? ''), ENT_QUOTES, 'UTF-8') ?>" required>
                </div>
                <div class="col-md-8 mb-3">
                    <label class="form-label">Họ tên <span class="text-danger">*</span></label>
                    <input type="text" name="ho_ten" class="form-control"
                           value="<?= htmlspecialchars((string) ($old['ho_ten'] ?? ''), ENT_QUOTES, 'UTF-8') ?>" required>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Email <span class="text-danger">*</span></label>
                    <input type="email" name="email" class="form-control"
                           value="<?= htmlspecialchars((string) ($old['email'] ?? ''), ENT_QUOTES, 'UTF-8') ?>" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Mật khẩu <span class="text-danger">*</span></label>
                    <input type="password" name="mat_khau" class="form-control" minlength="6" required>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Vai trò</label>
                    <?php $currentRole = (string) ($old['vai_tro'] ?? 'staff'); ?>
                    <select name="vai_tro" class="form-select">
                        <option value="staff" <?= $currentRole === 'staff' ? 'selected' : '' ?>>Nhân viên trực (staff)</option>
                        <option value="admin" <?= $currentRole === 'admin' ? 'selected' : '' ?>>Quản trị viên (admin)</option>
                    </select>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Trạng thái</label>
                    <?php $currentStatus = (int) ($old['trang_thai'] ?? 1); ?>
                    <select name="trang_thai" class="form-select">
                        <option value="1" <?= $currentStatus === 1 ? 'selected' : '' ?>>Hoạt động</option>
                        <option value="0" <?= $currentStatus === 0 ? 'selected' : '' ?>>Tạm khóa</option>
                    </select>
                </div>
            </div>

            <button type="submit" class="btn btn-primary">Lưu nhân sự</button>
        </form>
    </div>
</div>

<?php require ROOT_PATH . '/app/Views/layouts/footer.php'; ?>