<?php require_once __DIR__ . '/../layouts/header.php'; ?>
<?php
$currentUser   = $_SESSION['user'] ?? null;
$isAdmin       = ($currentUser['vai_tro'] ?? '') === 'admin';
$currentUserId = (int) ($currentUser['id'] ?? 0);

$viewMode  = $viewMode ?? 'all';
$refDate   = $refDate ?? date('Y-m-d');
$roomId    = (int) ($roomId ?? 0);
$userId    = (int) ($userId ?? 0);
$rooms     = $rooms ?? [];
$users     = $users ?? [];
$weekStart = $weekStart ?? null;
$weekEnd   = $weekEnd ?? null;

$flash = $_SESSION['flash'] ?? null;
if ($flash !== null) {
    unset($_SESSION['flash']);
}
?>

<div class="container py-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
        <div>
            <h2 class="h4 mb-0">Danh sách lịch trực phòng máy</h2>
            <?php if ($viewMode === 'week' && !empty($weekStart) && !empty($weekEnd)): ?>
                <small class="text-muted">
                    Tuần trực: <strong><?= htmlspecialchars(date('d/m/Y', strtotime((string) $weekStart)), ENT_QUOTES, 'UTF-8') ?></strong>
                    đến <strong><?= htmlspecialchars(date('d/m/Y', strtotime((string) $weekEnd)), ENT_QUOTES, 'UTF-8') ?></strong>
                </small>
            <?php elseif ($viewMode === 'day' && !empty($refDate)): ?>
                <small class="text-muted">
                    Ngày trực: <strong><?= htmlspecialchars(date('d/m/Y', strtotime((string) $refDate)), ENT_QUOTES, 'UTF-8') ?></strong>
                </small>
            <?php endif; ?>
        </div>

        <?php if ($isAdmin): ?>
            <a href="<?= BASE_URL ?>/schedule/create" class="btn btn-primary">
                + Phân công lịch trực
            </a>
        <?php endif; ?>
    </div>

    <?php if (!empty($flash)): ?>
        <div class="alert alert-<?= htmlspecialchars((string) ($flash['type'] ?? 'info'), ENT_QUOTES, 'UTF-8') ?> alert-dismissible fade show" role="alert">
            <?= htmlspecialchars((string) ($flash['message'] ?? ''), ENT_QUOTES, 'UTF-8') ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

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

    <!-- Bộ lọc theo phòng, ngày, nhân sự & chế độ xem Ngày / Tuần -->
    <form method="GET" action="<?= BASE_URL ?>/schedule/index" class="card card-body shadow-sm mb-3">
        <div class="row g-2 align-items-end">
            <div class="col-md-2">
                <label for="filter_view" class="form-label mb-1">Chế độ xem</label>
                <select id="filter_view" name="view" class="form-select">
                    <option value="all"  <?= $viewMode === 'all'  ? 'selected' : '' ?>>Tất cả</option>
                    <option value="day"  <?= $viewMode === 'day'  ? 'selected' : '' ?>>Theo ngày</option>
                    <option value="week" <?= $viewMode === 'week' ? 'selected' : '' ?>>Theo tuần</option>
                </select>
            </div>

            <div class="col-md-2">
                <label for="filter_date" class="form-label mb-1">Ngày trực</label>
                <input id="filter_date" type="date" name="date" class="form-control"
                       value="<?= htmlspecialchars((string) $refDate, ENT_QUOTES, 'UTF-8') ?>">
            </div>

            <div class="col-md-3">
                <label for="filter_room" class="form-label mb-1">Phòng máy</label>
                <select id="filter_room" name="room_id" class="form-select">
                    <option value="">-- Tất cả phòng máy --</option>
                    <?php foreach ($rooms as $room): ?>
                        <option value="<?= (int) $room['id'] ?>" <?= $roomId === (int) $room['id'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars((string) (($room['ma_phong'] ?? '') . ' - ' . ($room['ten_phong'] ?? '')), ENT_QUOTES, 'UTF-8') ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="col-md-3">
                <label for="filter_user" class="form-label mb-1">Nhân sự phụ trách</label>
                <select id="filter_user" name="user_id" class="form-select">
                    <option value="">-- Tất cả nhân sự --</option>
                    <?php foreach ($users as $user): ?>
                        <option value="<?= (int) $user['id'] ?>" <?= $userId === (int) $user['id'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars((string) (($user['ma_nguoi_dung'] ?? '') . ' - ' . ($user['ho_ten'] ?? '')), ENT_QUOTES, 'UTF-8') ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="col-md-2 d-flex gap-1">
                <button type="submit" class="btn btn-success w-100">Lọc</button>
                <a href="<?= BASE_URL ?>/schedule/index" class="btn btn-outline-secondary">Đặt lại</a>
            </div>
        </div>
    </form>

    <div class="card shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Ngày trực</th>
                        <th>Phòng máy</th>
                        <th>Ca trực</th>
                        <th>Nhân sự trực</th>
                        <th>Trạng thái</th>
                        <th>Ghi chú</th>
                        <th class="text-end">Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($schedules)): ?>
                        <tr>
                            <td colspan="8" class="text-center text-muted py-4">
                                Không có lịch trực nào phù hợp với điều kiện lọc.
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($schedules as $index => $row): ?>
                            <?php
                            $status      = (string) ($row['trang_thai'] ?? 'chua_truc');
                            $isCompleted = $status === 'hoan_thanh';
                            $isAbsent    = $status === 'vang';
                            $canToggle   = $isAdmin || ((int) ($row['user_id'] ?? 0) === $currentUserId);
                            ?>
                            <tr>
                                <td><?= $index + 1 ?></td>
                                <td><?= !empty($row['ngay_truc']) ? htmlspecialchars(date('d/m/Y', strtotime((string) $row['ngay_truc'])), ENT_QUOTES, 'UTF-8') : '' ?></td>
                                <td><?= htmlspecialchars((string) ($row['ten_phong'] ?? $row['ma_phong'] ?? ''), ENT_QUOTES, 'UTF-8') ?></td>
                                <td><?= htmlspecialchars((string) ($row['ten_ca'] ?? ''), ENT_QUOTES, 'UTF-8') ?></td>
                                <td><?= htmlspecialchars((string) ($row['ho_ten'] ?? ''), ENT_QUOTES, 'UTF-8') ?></td>
                                <td>
                                    <?php if ($isCompleted): ?>
                                        <span class="badge bg-success">Hoàn thành</span>
                                    <?php elseif ($isAbsent): ?>
                                        <span class="badge bg-danger">Vắng</span>
                                    <?php else: ?>
                                        <span class="badge bg-secondary">Chưa trực</span>
                                    <?php endif; ?>
                                </td>
                                <td><?= htmlspecialchars((string) ($row['ghi_chu'] ?? ''), ENT_QUOTES, 'UTF-8') ?></td>
                                <td class="text-end text-nowrap">
                                    <?php if ($canToggle): ?>
                                        <form action="<?= BASE_URL ?>/schedule/toggleStatus/<?= (int) $row['id'] ?>" method="POST" class="d-inline">
                                            <button type="submit" class="btn btn-sm <?= $isCompleted ? 'btn-outline-secondary' : 'btn-outline-success' ?>">
                                                <?= $isCompleted ? 'Đặt lại chưa trực' : 'Xác nhận đã trực' ?>
                                            </button>
                                        </form>
                                    <?php endif; ?>

                                    <?php if ($isAdmin): ?>
                                        <a href="<?= BASE_URL ?>/schedule/edit/<?= (int) $row['id'] ?>" class="btn btn-sm btn-warning">
                                            Sửa
                                        </a>
                                        <form action="<?= BASE_URL ?>/schedule/delete/<?= (int) $row['id'] ?>" method="POST" class="d-inline" onsubmit="return confirm('Bạn có chắc muốn xóa lịch trực này?');">
                                            <button type="submit" class="btn btn-sm btn-danger">
                                                Xóa
                                            </button>
                                        </form>
                                    <?php endif; ?>

                                    <?php if (!$canToggle && !$isAdmin): ?>
                                        <span class="text-muted small">Chỉ xem</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <?php if (!empty($memberStats)): ?>
        <div class="card shadow-sm mt-4">
            <div class="card-header bg-light">
                <strong>Thống kê số ca trực theo từng thành viên</strong>
            </div>
            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Mã</th>
                            <th>Họ tên</th>
                            <th>Vai trò</th>
                            <th class="text-center">Tổng ca</th>
                            <th class="text-center">Hoàn thành</th>
                            <th class="text-center">Chưa trực</th>
                            <th class="text-center">Vắng</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($memberStats as $idx => $stat): ?>
                            <tr>
                                <td><?= $idx + 1 ?></td>
                                <td><?= htmlspecialchars((string) ($stat['ma_nguoi_dung'] ?? ''), ENT_QUOTES, 'UTF-8') ?></td>
                                <td><?= htmlspecialchars((string) ($stat['ho_ten'] ?? ''), ENT_QUOTES, 'UTF-8') ?></td>
                                <td><?= htmlspecialchars((string) ($stat['vai_tro'] ?? ''), ENT_QUOTES, 'UTF-8') ?></td>
                                <td class="text-center"><strong><?= (int) ($stat['tong_ca'] ?? 0) ?></strong></td>
                                <td class="text-center"><span class="badge bg-success"><?= (int) ($stat['so_ca_hoan_thanh'] ?? 0) ?></span></td>
                                <td class="text-center"><span class="badge bg-secondary"><?= (int) ($stat['so_ca_chua_truc'] ?? 0) ?></span></td>
                                <td class="text-center"><span class="badge bg-danger"><?= (int) ($stat['so_ca_vang'] ?? 0) ?></span></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    <?php endif; ?>
</div>
<?php require_once __DIR__ . '/../layouts/footer.php'; ?>