<?php require ROOT_PATH . '/app/Views/layouts/header.php'; ?>

<div class="row justify-content-center">
    <div class="col-md-8 col-lg-7">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0"><?= $mode === 'edit' ? 'Cập nhật phòng máy' : 'Thêm phòng máy mới' ?></h5>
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
                        <label for="ma_phong" class="form-label">Mã phòng <span class="text-danger">*</span></label>
                        <input type="text" id="ma_phong" name="ma_phong" class="form-control"
                               value="<?= htmlspecialchars($form['ma_phong']) ?>" placeholder="Ví dụ: PM01" required>
                    </div>

                    <div class="mb-3">
                        <label for="ten_phong" class="form-label">Tên phòng máy <span class="text-danger">*</span></label>
                        <input type="text" id="ten_phong" name="ten_phong" class="form-control"
                               value="<?= htmlspecialchars($form['ten_phong']) ?>" placeholder="Ví dụ: Phòng thực hành Tin học 1" required>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="so_may" class="form-label">Số lượng máy <span class="text-danger">*</span></label>
                            <input type="number" id="so_may" name="so_may" min="1" class="form-control"
                                   value="<?= (int) $form['so_may'] ?>" required>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="trang_thai" class="form-label">Trạng thái</label>
                            <select id="trang_thai" name="trang_thai" class="form-select">
                                <option value="hoat_dong" <?= $form['trang_thai'] === 'hoat_dong' ? 'selected' : '' ?>>Hoạt động</option>
                                <option value="bao_tri" <?= $form['trang_thai'] === 'bao_tri' ? 'selected' : '' ?>>Bảo trì</option>
                                <option value="ngung_hoat_dong" <?= $form['trang_thai'] === 'ngung_hoat_dong' ? 'selected' : '' ?>>Ngừng hoạt động</option>
                            </select>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label for="vi_tri" class="form-label">Vị trí <span class="text-danger">*</span></label>
                        <input type="text" id="vi_tri" name="vi_tri" class="form-control"
                               value="<?= htmlspecialchars($form['vi_tri']) ?>" placeholder="Ví dụ: Tầng 2 - Dãy nhà A" required>
                    </div>

                    <div class="d-flex justify-content-end gap-2">
                        <a href="<?= htmlspecialchars(BASE_URL) ?>/room/index" class="btn btn-outline-secondary">Quay lại</a>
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