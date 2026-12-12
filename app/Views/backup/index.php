<?php require_once __DIR__ . '/../layouts/header.php'; ?>
<div class="container py-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
        <div>
            <h2 class="h4 mb-0">Sao lưu &amp; Phục hồi Hệ thống</h2>
            <small class="text-muted">Quản lý bản sao lưu cơ sở dữ liệu (.sql) và mã nguồn website (.zip)</small>
        </div>
        <div class="d-flex gap-2">
            <form method="POST" action="<?= BASE_URL ?>/backup/backupDb" class="d-inline">
                <button type="submit" class="btn btn-success">Sao lưu CSDL (.sql)</button>
            </form>
            <form method="POST" action="<?= BASE_URL ?>/backup/backupFull" class="d-inline">
                <button type="submit" class="btn btn-success" <?= empty($zipSupported) ? 'disabled' : '' ?>>
                    Sao lưu Website + CSDL (.zip)
                </button>
            </form>
        </div>
    </div>

    <?php if (!empty($msg)): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <?= htmlspecialchars((string) $msg, ENT_QUOTES, 'UTF-8') ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <?php if (!empty($err)): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <?= htmlspecialchars((string) $err, ENT_QUOTES, 'UTF-8') ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <div class="card shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Tên tệp</th>
                        <th>Loại bản sao</th>
                        <th>Dung lượng</th>
                        <th>Người thực hiện</th>
                        <th>Ngày tạo</th>
                        <th class="text-end">Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($logs)): ?>
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">Chưa có bản sao lưu nào.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($logs as $i => $log): ?>
                            <?php
                            $fileName = (string) ($log['ten_file'] ?? '');
                            $isSql    = str_ends_with(strtolower($fileName), '.sql');
                            $ngayTao  = !empty($log['ngay_tao']) ? date('d/m/Y H:i', strtotime((string) $log['ngay_tao'])) : '-';
                            ?>
                            <tr>
                                <td><?= $i + 1 ?></td>
                                <td><code><?= htmlspecialchars($fileName, ENT_QUOTES, 'UTF-8') ?></code></td>
                                <td><span class="badge bg-secondary"><?= htmlspecialchars((string) ($log['loai_ban_sao'] ?? ''), ENT_QUOTES, 'UTF-8') ?></span></td>
                                <td><?= htmlspecialchars((string) ($log['kich_thuoc'] ?? '-'), ENT_QUOTES, 'UTF-8') ?></td>
                                <td><?= htmlspecialchars((string) ($log['ten_nguoi_thuc_hien'] ?? 'Hệ thống'), ENT_QUOTES, 'UTF-8') ?></td>
                                <td><?= $ngayTao ?></td>
                                <td class="text-end text-nowrap">
                                    <a href="<?= BASE_URL ?>/backup/download?file=<?= urlencode($fileName) ?>" class="btn btn-sm btn-outline-primary">Tải về</a>
                                    <?php if ($isSql): ?>
                                        <form method="POST" action="<?= BASE_URL ?>/backup/restoreDb" class="d-inline"
                                              onsubmit="return confirm('Phục hồi sẽ ghi đè dữ liệu hiện tại từ tệp <?= htmlspecialchars($fileName, ENT_QUOTES, 'UTF-8') ?>. Tiếp tục?');">
                                            <input type="hidden" name="file_name" value="<?= htmlspecialchars($fileName, ENT_QUOTES, 'UTF-8') ?>">
                                            <button type="submit" class="btn btn-sm btn-warning">Phục hồi</button>
                                        </form>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php require_once __DIR__ . '/../layouts/footer.php'; ?>