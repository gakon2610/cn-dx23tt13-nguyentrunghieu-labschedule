<?php

class BackupController extends Controller
{
    private BackupLog $backupModel;
    private PDO $db;
    private string $projectRoot;
    private string $backupDir;

    public function __construct()
    {
        $this->db          = Database::getConnection();
        $this->backupModel = $this->model('BackupLog');
        $this->projectRoot = dirname(__DIR__, 2);
        $this->backupDir   = $this->projectRoot . DIRECTORY_SEPARATOR . 'storage' . DIRECTORY_SEPARATOR . 'backups';
    }

    public function index(): void
    {
        $this->requireAdmin();

        $this->view('backup/index', [
            'title'        => 'Sao lưu & Phục hồi - LabSchedule',
            'activeMenu'   => 'backup',
            'logs'         => $this->backupModel->getAll(),
            'zipSupported' => class_exists('ZipArchive'),
            'msg'          => $_GET['msg'] ?? '',
            'err'          => $_GET['err'] ?? '',
        ]);
    }

    public function backupDb(): void
    {
        $this->requireAdmin();
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . BASE_URL . '/backup/index');
            exit;
        }

        try {
            $this->ensureBackupDir();
            $fileName = 'labschedule_db_' . date('Ymd_His') . '.sql';
            $fullPath = $this->backupDir . DIRECTORY_SEPARATOR . $fileName;

            if (file_put_contents($fullPath, $this->generateSqlDump()) === false) {
                throw new RuntimeException('Không thể ghi tệp sao lưu CSDL.');
            }

            $sizeStr = $this->formatSize((int) filesize($fullPath));
            $userId  = (int) ($this->currentUser()['id'] ?? 0) ?: null;
            $this->backupModel->create($fileName, 'db_sql', $sizeStr, $userId);

            header('Location: ' . BASE_URL . '/backup/index?msg=' . urlencode("Sao lưu CSDL thành công: {$fileName} ({$sizeStr})."));
            exit;
        } catch (Throwable $e) {
            header('Location: ' . BASE_URL . '/backup/index?err=' . urlencode('Lỗi sao lưu CSDL: ' . $e->getMessage()));
            exit;
        }
    }

    public function backupFull(): void
    {
        $this->requireAdmin();
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . BASE_URL . '/backup/index');
            exit;
        }

        if (!class_exists('ZipArchive')) {
            header('Location: ' . BASE_URL . '/backup/index?err=' . urlencode('PHP chưa bật tiện ích ZipArchive.'));
            exit;
        }

        try {
            $this->ensureBackupDir();
            $ts      = date('Ymd_His');
            $zipName = "labschedule_full_{$ts}.zip";
            $zipPath = $this->backupDir . DIRECTORY_SEPARATOR . $zipName;

            $sqlTemp = $this->backupDir . DIRECTORY_SEPARATOR . "db_snapshot_{$ts}.sql";
            file_put_contents($sqlTemp, $this->generateSqlDump());

            $zip = new ZipArchive();
            if ($zip->open($zipPath, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
                throw new RuntimeException('Không thể khởi tạo tệp ZIP.');
            }

            foreach (['app', 'core', 'config', 'public'] as $dir) {
                $fullDir = $this->projectRoot . DIRECTORY_SEPARATOR . $dir;
                if (is_dir($fullDir)) {
                    $this->addFolderToZip($zip, $fullDir, $dir);
                }
            }
            $zip->addFile($sqlTemp, "database/db_snapshot_{$ts}.sql");
            $zip->close();
            @unlink($sqlTemp);

            $sizeStr = $this->formatSize((int) filesize($zipPath));
            $userId  = (int) ($this->currentUser()['id'] ?? 0) ?: null;
            $this->backupModel->create($zipName, 'full', $sizeStr, $userId);

            header('Location: ' . BASE_URL . '/backup/index?msg=' . urlencode("Sao lưu Website + CSDL thành công: {$zipName} ({$sizeStr})."));
            exit;
        } catch (Throwable $e) {
            header('Location: ' . BASE_URL . '/backup/index?err=' . urlencode('Lỗi sao lưu website: ' . $e->getMessage()));
            exit;
        }
    }

    public function restoreDb(): void
    {
        $this->requireAdmin();
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . BASE_URL . '/backup/index');
            exit;
        }

        $safeFile = basename((string) ($_POST['file_name'] ?? ''));
        $fullPath = $this->backupDir . DIRECTORY_SEPARATOR . $safeFile;

        if ($safeFile === '' || !str_ends_with(strtolower($safeFile), '.sql') || !is_file($fullPath)) {
            header('Location: ' . BASE_URL . '/backup/index?err=' . urlencode('Tệp .sql phục hồi không hợp lệ hoặc không tồn tại.'));
            exit;
        }

        try {
            $sql = file_get_contents($fullPath);
            if ($sql === false || trim($sql) === '') {
                throw new RuntimeException('Tệp .sql rỗng hoặc không đọc được.');
            }

            $sql = str_replace("\xEF\xBB\xBF", '', $sql);

            // Lưu tạm nhật ký sao lưu hiện tại để không mất lịch sử bản sao lưu mới nhất
            $existingLogs = [];
            try {
                $existingLogs = $this->db->query("SELECT * FROM `backup_logs` ORDER BY `id` ASC")->fetchAll(PDO::FETCH_ASSOC);
            } catch (Throwable $e) {
                $existingLogs = [];
            }

            try {
                $this->db->exec("SET NAMES utf8mb4 COLLATE utf8mb4_unicode_ci");
                $this->db->exec("SET CHARACTER SET utf8mb4");
                $this->db->exec("SET FOREIGN_KEY_CHECKS = 0");

                foreach ($this->splitSqlStatements($sql) as $stmt) {
                    $trimmed = trim($stmt);
                    if ($trimmed === '' || preg_match('/^(--|\/\*)/', $trimmed)) {
                        continue;
                    }
                    if (preg_match('/^USE\s+`?[\w-]+`?\s*;?$/i', $trimmed)) {
                        continue;
                    }
                    $this->db->exec("SET NAMES utf8mb4 COLLATE utf8mb4_unicode_ci");
                    $this->db->exec($trimmed);
                }

                $this->db->exec("SET FOREIGN_KEY_CHECKS = 1");
            } catch (Throwable $e) {
                error_log('[restoreDb failed stmt]: ' . ($trimmed ?? ''));
                error_log('[hex] ' . bin2hex(mb_strcut($trimmed ?? '', 0, 400)));
                try {
                    $this->db->exec('SET FOREIGN_KEY_CHECKS = 1');
                } catch (Throwable $ignored) {
                }
                throw $e;
            }

            // Khôi phục lại các dòng nhật ký sao lưu chưa có sau khi nạp file .sql
            foreach ($existingLogs as $logRow) {
                $stmt = $this->db->prepare(
                    "INSERT IGNORE INTO `backup_logs` (`id`, `ten_file`, `loai_ban_sao`, `kich_thuoc`, `nguoi_thuc_hien`, `ngay_tao`)
                     VALUES (:id, :ten_file, :loai_ban_sao, :kich_thuoc, :nguoi_thuc_hien, :ngay_tao)"
                );
                $stmt->execute([
                    ':id'              => $logRow['id'],
                    ':ten_file'        => $logRow['ten_file'],
                    ':loai_ban_sao'  => $logRow['loai_ban_sao'],
                    ':kich_thuoc'      => $logRow['kich_thuoc'],
                    ':nguoi_thuc_hien' => $logRow['nguoi_thuc_hien'],
                    ':ngay_tao'        => $logRow['ngay_tao'],
                ]);
            }

            header('Location: ' . BASE_URL . '/backup/index?msg=' . urlencode("Đã phục hồi CSDL thành công từ {$safeFile}."));
            exit;
        } catch (Throwable $e) {
            header('Location: ' . BASE_URL . '/backup/index?err=' . urlencode('Lỗi phục hồi CSDL: ' . $e->getMessage()));
            exit;
        }
    }

    public function download(): void
    {
        $this->requireAdmin();
        $safeFile = basename((string) ($_GET['file'] ?? ''));
        $fullPath = $this->backupDir . DIRECTORY_SEPARATOR . $safeFile;

        if ($safeFile === '' || !is_file($fullPath)) {
            header('Location: ' . BASE_URL . '/backup/index?err=' . urlencode('Không tìm thấy tệp tải về.'));
            exit;
        }

        header('Content-Description: File Transfer');
        header('Content-Type: application/octet-stream');
        header('Content-Disposition: attachment; filename="' . $safeFile . '"');
        header('Content-Length: ' . filesize($fullPath));
        readfile($fullPath);
        exit;
    }

    private function ensureBackupDir(): void
    {
        if (!is_dir($this->backupDir) && !mkdir($this->backupDir, 0775, true) && !is_dir($this->backupDir)) {
            throw new RuntimeException('Không thể tạo thư mục storage/backups.');
        }
    }

    private function generateSqlDump(): string
{
    $this->db->exec("SET NAMES utf8mb4 COLLATE utf8mb4_unicode_ci");
    $this->db->exec("SET CHARACTER SET utf8mb4");

    $tables = ['users', 'rooms', 'shifts', 'schedules', 'backup_logs'];
    $dump   = "-- LabSchedule SQL Backup\n-- Generated at: " . date('d/m/Y H:i:s') . "\nSET NAMES utf8mb4 COLLATE utf8mb4_unicode_ci;\nSET FOREIGN_KEY_CHECKS = 0;\n\n";

    foreach ($tables as $table) {
        $create = $this->db->query("SHOW CREATE TABLE `{$table}`")->fetch(PDO::FETCH_ASSOC);
        $dump  .= "DROP TABLE IF EXISTS `{$table}`;\n" . ($create['Create Table'] ?? '') . ";\n\n";

        $rows = $this->db->query("SELECT * FROM `{$table}`")->fetchAll(PDO::FETCH_ASSOC);
        foreach ($rows as $row) {
            $cols  = array_map(fn($c) => "`{$c}`", array_keys($row));
            $vals  = array_map(
                fn($v) => $v === null ? 'NULL' : $this->db->quote((string) $v),
                array_values($row)
            );
            $dump .= "INSERT INTO `{$table}` (" . implode(', ', $cols) . ") VALUES (" . implode(', ', $vals) . ");\n";
        }
        $dump .= "\n";
    }

    return $dump . "SET FOREIGN_KEY_CHECKS = 1;\n";
}

    private function addFolderToZip(ZipArchive $zip, string $folderPath, string $zipPrefix): void
{
    $it = new RecursiveIteratorIterator(
        new RecursiveDirectoryIterator($folderPath, RecursiveDirectoryIterator::SKIP_DOTS),
        RecursiveIteratorIterator::SELF_FIRST
    );
    foreach ($it as $item) {
        $sub = str_replace('\\', '/', $it->getSubPathName());

        if ($zipPrefix === 'config' && $sub === 'config.php') {
            continue;
        }

        $local = $zipPrefix . '/' . $sub;
        $item->isDir() ? $zip->addEmptyDir($local) : $zip->addFile($item->getPathname(), $local);
    }
}

    private function splitSqlStatements(string $sql): array
{
    if (str_starts_with($sql, "\xEF\xBB\xBF")) {
        $sql = substr($sql, 3); // bỏ BOM ở đầu file
    }

    $statements = [];
    $buf = '';
    $len = strlen($sql);
    $inQuote = false;

    for ($i = 0; $i < $len; $i++) {
        $c = $sql[$i];

        if ($inQuote) {
            $buf .= $c;
            if ($c === '\\' && $i + 1 < $len) {      // ký tự thoát: \' \\ \n ...
                $buf .= $sql[++$i];
            } elseif ($c === "'") {
                if ($i + 1 < $len && $sql[$i + 1] === "'") {  // '' là nháy đôi
                    $buf .= $sql[++$i];
                } else {
                    $inQuote = false;
                }
            }
            continue;
        }

        if ($c === "'") {
            $inQuote = true;
            $buf .= $c;
        } elseif ($c === '-' && ($sql[$i + 1] ?? '') === '-' && ctype_space($sql[$i + 2] ?? ' ')) {
            while ($i < $len && $sql[$i] !== "\n") {   // bỏ chú thích -- ...
                $i++;
            }
        } elseif ($c === ';') {
            $s = trim($buf);
            if ($s !== '') {
                $statements[] = $s;
            }
            $buf = '';
        } else {
            $buf .= $c;
        }
    }

    if (trim($buf) !== '') {
        $statements[] = trim($buf);
    }
    return $statements;
}

    private function formatSize(int $bytes): string
    {
        return $bytes >= 1048576
            ? number_format($bytes / 1048576, 2) . ' MB'
            : number_format(max($bytes, 0) / 1024, 2) . ' KB';
    }
}