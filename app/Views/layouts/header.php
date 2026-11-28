<?php
$currentPage = $activeMenu ?? 'home';
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($title ?? 'LabSchedule MVC') ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light d-flex flex-column min-vh-100">
<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-semibold" href="<?= htmlspecialchars(BASE_URL) ?>/home/index">
            LabSchedule
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="mainNavbar">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item">
                    <a class="nav-link <?= $currentPage === 'home' ? 'active fw-semibold' : '' ?>"
                       href="<?= htmlspecialchars(BASE_URL) ?>/home/index">Trang chủ</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= $currentPage === 'room' ? 'active fw-semibold' : '' ?>"
                       href="<?= htmlspecialchars(BASE_URL) ?>/room/index">Phòng máy</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= $currentPage === 'shift' ? 'active fw-semibold' : '' ?>"
                       href="<?= htmlspecialchars(BASE_URL) ?>/shift/index">Ca trực</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= $currentPage === 'schedule' ? 'active fw-semibold' : '' ?>"
                       href="<?= htmlspecialchars(BASE_URL) ?>/schedule/index">Lịch trực</a>
                </li>
                <li class="nav-item">
                     <a class="nav-link <?= ($activeMenu ?? '') === 'user' ? 'active' : '' ?>" href="<?= BASE_URL ?>/user/index">Nhân sự</a>
                </li>
            </ul>
            <?php if (!empty($dbStatus)): ?>
                <span class="navbar-text text-info small">
                    <?= htmlspecialchars($dbStatus) ?>
                </span>
            <?php endif; ?>
        </div>
    </div>
</nav>

<main class="container py-4 flex-grow-1">