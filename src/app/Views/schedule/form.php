<?php require ROOT_PATH . '/app/Views/layouts/header.php'; ?>

<div class="row justify-content-center">
    <div class="col-md-8 col-lg-7">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0"><?= $mode === 'edit' ? 'Cập nhật lịch trực' : 'Phân công lịch trực mới' ?></h5>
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
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="room_id" class="form-label">Phòng máy <span class="text-danger">*</span></label>
                            <select id="room_id" name="room_id" class="form-select" required>
                                <?php foreach ($rooms as $room): ?>
                                    <option value="<?= (int) $room['id'] ?>"
                                        <?= (int) $form['room_id'] === (int) $room['id'] ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($room['ma_phong'] . ' - ' . $room['ten_phong']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="shift_id" class="form-label">Ca trực <span class="text-danger">*</span></label>
                            <select id="shift_id" name="shift_id" class="form-select" required>
                                <?php foreach ($shifts as $shift): ?>
                                    <?php
                                        $sTime = substr((string) $shift['gio_bat_dau'], 0, 5);
                                        $eTime = substr((string) $shift['gio_ket_thuc'], 0, 5);
                                    ?>
                                    <option value="<?= (int) $shift['id'] ?>"
                                        <?= (int) $form['shift_id'] === (int) $shift['id'] ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($shift['ten_ca'] . ' (' . $sTime . ' - ' . $eTime . ')') ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="user_id" class="form-label">Nhân sự trực <span class="text-danger">*</span></label>
                            <select id="user_id" name="user_id" class="form-select" required>
                                <?php foreach ($users as $u): ?>
                                    <option value="<?= (int) $u['id'] ?>"
                                        <?= (int) $form['user_id'] === (int) $u['id'] ? 'selected' : '' ?>>
                                        <?= htmlspecialchars((string) ($u['ho_ten'] ?? $u['email'] ?? ('User #' . $u['id']))) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="ngay_truc" class="form-label">Ngày trực <span class="text-danger">*</span></label>
                            <input type="text" id="ngay_truc" name="ngay_truc" class="form-control"
                                   value="<?= htmlspecialchars((string) $form['ngay_truc']) ?>"
                                   placeholder="dd/mm/yyyy" autocomplete="off" required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="trang_thai" class="form-label">Trạng thái</label>
                        <select id="trang_thai" name="trang_thai" class="form-select">
                            <option value="chua_truc" <?= $form['trang_thai'] === 'chua_truc' ? 'selected' : '' ?>>Chưa trực</option>
                            <option value="hoan_thanh" <?= $form['trang_thai'] === 'hoan_thanh' ? 'selected' : '' ?>>Hoàn thành</option>
                            <option value="vang" <?= $form['trang_thai'] === 'vang' ? 'selected' : '' ?>>Vắng</option>
                        </select>
                    </div>

                    <div class="mb-4">
                        <label for="ghi_chu" class="form-label">Ghi chú</label>
                        <textarea id="ghi_chu" name="ghi_chu" rows="3" class="form-control"
                                  placeholder="Ghi chú bàn giao hoặc tình trạng phòng máy..."><?= htmlspecialchars((string) $form['ghi_chu']) ?></textarea>
                    </div>

                    <div class="d-flex justify-content-end gap-2">
                        <a href="<?= htmlspecialchars(BASE_URL) ?>/schedule/index" class="btn btn-outline-secondary">Quay lại</a>
                        <button type="submit" class="btn btn-primary">
                            <?= $mode === 'edit' ? 'Lưu thay đổi' : 'Lưu lịch trực' ?>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr@4.6.13/dist/flatpickr.min.css">
<script src="https://cdn.jsdelivr.net/npm/flatpickr@4.6.13/dist/flatpickr.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/flatpickr@4.6.13/dist/l10n/vn.js"></script>
<script>
    flatpickr('#ngay_truc', {
        locale: 'vn',
        dateFormat: 'Y-m-d',   // giá trị gửi lên server (giữ nguyên)
        altInput: true,
        altFormat: 'd/m/Y',    // giá trị hiển thị: ngày/tháng/năm
        allowInput: false
    });
</script>

<?php require ROOT_PATH . '/app/Views/layouts/footer.php'; ?>