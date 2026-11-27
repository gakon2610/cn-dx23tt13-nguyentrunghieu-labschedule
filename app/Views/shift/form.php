<?php require ROOT_PATH . '/app/Views/layouts/header.php'; ?>

<div class="row justify-content-center">
    <div class="col-md-8 col-lg-6">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0"><?= $mode === 'edit' ? 'Cập nhật ca trực' : 'Thêm ca trực mới' ?></h5>
            </div>
            <div class="card-body">
                <?php if (!empty($errors)): ?>
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            <?php foreach ($errors as $err): ?>
                                <li><?= htmlspecialchars($err) ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <form action="<?= htmlspecialchars($actionUrl) ?>" method="POST">
                    <div class="mb-3">
                        <label for="ten_ca" class="form-label">Tên ca trực <span class="text-danger">*</span></label>
                        <input type="text" id="ten_ca" name="ten_ca" class="form-control"
                               value="<?= htmlspecialchars($form['ten_ca']) ?>" placeholder="Ví dụ: Ca sáng" required>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-4">
                            <label for="gio_bat_dau" class="form-label">Giờ bắt đầu <span class="text-danger">*</span></label>
                            <input type="time" id="gio_bat_dau" name="gio_bat_dau" class="form-control"
                                   value="<?= htmlspecialchars($form['gio_bat_dau']) ?>" required>
                        </div>

                        <div class="col-md-6 mb-4">
                            <label for="gio_ket_thuc" class="form-label">Giờ kết thúc <span class="text-danger">*</span></label>
                            <input type="time" id="gio_ket_thuc" name="gio_ket_thuc" class="form-control"
                                   value="<?= htmlspecialchars($form['gio_ket_thuc']) ?>" required>
                        </div>
                    </div>

                    <div class="d-flex justify-content-end gap-2">
                        <a href="<?= htmlspecialchars(BASE_URL) ?>/shift/index" class="btn btn-outline-secondary">Quay lại</a>
                        <button type="submit" class="btn btn-primary">
                            <?= $mode === 'edit' ? 'Lưu thay đổi' : 'Thêm mới' ?>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php require ROOT_PATH . '/app/Views/layouts/footer.php'; ?>