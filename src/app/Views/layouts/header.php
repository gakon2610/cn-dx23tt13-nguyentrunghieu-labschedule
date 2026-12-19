<?php
$currentPage = $activeMenu ?? 'home';
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($title ?? 'LabSchedule MVC', ENT_QUOTES, 'UTF-8') ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .navbar-success-custom {
            background-color: #198754 !important;
        }
        .navbar-success-custom .nav-link:hover,
        .navbar-success-custom .nav-link.active {
            color: #ffffff !important;
            background-color: rgba(255, 255, 255, 0.16);
            border-radius: 0.375rem;
        }
        .btn-primary {
            background-color: #198754 !important;
            border-color: #198754 !important;
            color: #ffffff !important;
        }
        .btn-primary:hover,
        .btn-primary:focus,
        .btn-primary:active {
            background-color: #157347 !important;
            border-color: #157347 !important;
            color: #ffffff !important;
        }
    </style>
</head>
<body class="bg-light d-flex flex-column min-vh-100">
<?php
$baseUrl     = rtrim((string) (defined('BASE_URL') ? BASE_URL : ''), '/');
$currentPage = $activeMenu ?? 'home';
$currentUser = $_SESSION['user'] ?? null;
$isLoggedIn  = is_array($currentUser) && !empty($currentUser);
$userRole    = strtolower(trim((string) ($currentUser['vai_tro'] ?? 'staff')));
$isAdmin     = ($userRole === 'admin');
$activeMenu  = $activeMenu ?? '';
?>

<nav class="navbar navbar-expand-lg navbar-dark navbar-success-custom shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-bold" href="<?= BASE_URL ?>/home/index">
            LabSchedule
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar" aria-controls="mainNavbar" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="mainNavbar">
            <?php if ($isLoggedIn): ?>
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <?php if ((($_SESSION['user']['vai_tro'] ?? '') === 'admin')): ?>
                        <li class="nav-item">
                            <a class="nav-link <?= (($activeMenu ?? '') === 'backup') ? 'active' : '' ?>"
                                href="<?= BASE_URL ?>/backup/index">
                                Sao lưu
                            </a>
                        </li>
                    <?php endif; ?>
                    <li class="nav-item">
                        <a class="nav-link <?= $activeMenu === 'home' ? 'active fw-semibold' : '' ?>" href="<?= BASE_URL ?>/home/index">
                            Trang chủ
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= $activeMenu === 'schedule' ? 'active fw-semibold' : '' ?>" href="<?= BASE_URL ?>/schedule/index">
                            Lịch trực
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= $activeMenu === 'room' ? 'active fw-semibold' : '' ?>" href="<?= BASE_URL ?>/room/index">
                            Phòng máy
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= $activeMenu === 'shift' ? 'active fw-semibold' : '' ?>" href="<?= BASE_URL ?>/shift/index">
                            Ca trực
                        </a>
                    </li>

                    <?php if ($isAdmin): ?>
                        <li class="nav-item">
                            <a class="nav-link <?= $activeMenu === 'user' ? 'active fw-semibold' : '' ?>" href="<?= BASE_URL ?>/user/index">
                                Nhân sự
                            </a>
                        </li>
                    <?php endif; ?>
                </ul>

                <div class="d-flex align-items-center gap-2 text-white">
                    <span class="small">
                        Xin chào, <strong><?= htmlspecialchars((string) ($currentUser['ho_ten'] ?? ''), ENT_QUOTES, 'UTF-8') ?></strong>
                        <span class="badge <?= $isAdmin ? 'bg-warning text-dark' : 'bg-light text-success' ?> ms-1">
                            <?= $isAdmin ? 'Admin' : 'Staff' ?>
                        </span>
                    </span>
                    <a href="<?= BASE_URL ?>/auth/logout" class="btn btn-outline-light btn-sm ms-2">
                        Đăng xuất
                    </a>
                </div>
            <?php else: ?>
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="btn btn-light btn-sm text-success fw-semibold" href="<?= BASE_URL ?>/auth/login">
                            Đăng nhập
                        </a>
                    </li>
                </ul>
            <?php endif; ?>
        </div>
    </div>
</nav>

<main class="container py-4 flex-grow-1">