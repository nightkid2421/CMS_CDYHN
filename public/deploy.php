<?php
/**
 * ============================================================
 * CMS CĐYHN — Deploy Script (All-in-One)
 * ============================================================
 * Script này làm TẤT CẢ trên server:
 * 1. Tải & cài Composer
 * 2. Cài dependencies (vendor/)
 * 3. Generate APP_KEY
 * 4. Chạy migration
 * 5. Seed dữ liệu
 * 6. Tối ưu hóa
 *
 * ⚠️ SAU KHI CHẠY XONG → XÓA FILE NÀY NGAY!
 * ============================================================
 */

set_time_limit(600); // 10 phút
ini_set('display_errors', 1);
ini_set('memory_limit', '512M');
error_reporting(E_ALL);

// Xác định base path
$basePath = realpath(__DIR__ . '/..');
if (!file_exists($basePath . '/artisan')) {
    $basePath = __DIR__;
}
if (!file_exists($basePath . '/artisan')) {
    die("❌ Không tìm thấy file 'artisan'. Kiểm tra lại cấu trúc thư mục.<br>Current: " . __DIR__);
}

echo "<!DOCTYPE html><html><head><meta charset='utf-8'><title>Deploy CMS CĐYHN</title>";
echo "<style>body{font-family:'Courier New',monospace;background:#1a1a2e;color:#eee;padding:40px;line-height:1.8;}";
echo ".ok{color:#00ff88;}.err{color:#ff4444;}.warn{color:#ffaa00;}.info{color:#44aaff;}";
echo "h1{color:#667eea;border-bottom:2px solid #333;padding-bottom:10px;}";
echo ".box{background:#16213e;border:1px solid #333;border-radius:8px;padding:20px;margin:15px 0;}";
echo "</style></head><body>";

echo "<h1>🚀 CMS CĐYHN — Thiết lập hệ thống</h1>";
echo "<div class='box'>";
echo "<span class='info'>📂 Base path:</span> {$basePath}<br>";
echo "<span class='info'>📂 Public path:</span> " . __DIR__ . "<br>";
echo "<span class='info'>🖥️ PHP Web:</span> " . phpversion() . "<br>";

// Tìm PHP 8.1+ binary cho CLI
$phpBin = 'php'; // mặc định
$phpPaths = [
    '/usr/local/bin/ea-php83',
    '/usr/local/bin/ea-php82',
    '/usr/local/bin/ea-php81',
    '/opt/alt/php83/usr/bin/php',
    '/opt/alt/php82/usr/bin/php',
    '/opt/alt/php81/usr/bin/php',
    '/usr/bin/php8.3',
    '/usr/bin/php8.2',
    '/usr/bin/php8.1',
    '/opt/cpanel/ea-php83/root/usr/bin/php',
    '/opt/cpanel/ea-php82/root/usr/bin/php',
    '/opt/cpanel/ea-php81/root/usr/bin/php',
];

foreach ($phpPaths as $path) {
    if (file_exists($path)) {
        $version = trim(shell_exec("{$path} -r \"echo PHP_VERSION;\" 2>/dev/null") ?? '');
        if (version_compare($version, '8.1.0', '>=')) {
            $phpBin = $path;
            echo "<span class='ok'>🖥️ PHP CLI:</span> {$path} (v{$version})<br>";
            break;
        }
    }
}

if ($phpBin === 'php') {
    // Kiểm tra php mặc định
    $defaultVersion = trim(shell_exec("php -r \"echo PHP_VERSION;\" 2>/dev/null") ?? '');
    echo "<span class='warn'>🖥️ PHP CLI:</span> php (v{$defaultVersion})<br>";
    if (version_compare($defaultVersion, '8.1.0', '<')) {
        echo "<br><span class='err'>⚠️ PHP CLI quá cũ ({$defaultVersion}). Cần PHP 8.1+</span><br>";
        echo "<span class='info'>Đang tìm tất cả PHP trên server...</span><br>";
        $findResult = trim(shell_exec("find /usr/local/bin /opt -name 'php*' -type f 2>/dev/null | head -20") ?? '');
        $whichResult = trim(shell_exec("which php 2>/dev/null && ls -la /usr/local/bin/ea-php* 2>/dev/null && ls -la /opt/alt/php*/usr/bin/php 2>/dev/null && ls -la /opt/cpanel/ea-php*/root/usr/bin/php 2>/dev/null") ?? '');
        echo "<pre style='background:#0d1117;padding:10px;border-radius:4px;font-size:11px;max-height:200px;overflow:auto;'>" . htmlspecialchars($findResult . "\n---\n" . $whichResult) . "</pre>";
    }
}

echo "</div>";

// ============================================================
// Hàm helper
// ============================================================
function runCmd($cmd, $cwd = null) {
    $output = [];
    $code = 0;
    if ($cwd) {
        $cmd = "cd " . escapeshellarg($cwd) . " && " . $cmd;
    }
    exec($cmd . " 2>&1", $output, $code);
    return ['output' => implode("\n", $output), 'code' => $code];
}

function printStep($num, $title) {
    echo "<div class='box'>";
    echo "<strong>📌 Step {$num}: {$title}</strong><br><br>";
}

function printOk($msg) { echo "<span class='ok'>✅ {$msg}</span><br>"; }
function printErr($msg) { echo "<span class='err'>❌ {$msg}</span><br>"; }
function printWarn($msg) { echo "<span class='warn'>⚠️ {$msg}</span><br>"; }
function printInfo($msg) { echo "<span class='info'>ℹ️ {$msg}</span><br>"; }
function endStep() { echo "</div>"; flush(); ob_flush(); }

// ============================================================
// STEP 0: Tạo thư mục cần thiết
// ============================================================
printStep(0, "Tạo thư mục hệ thống");

$dirs = [
    $basePath . '/storage/framework/sessions',
    $basePath . '/storage/framework/views',
    $basePath . '/storage/framework/cache/data',
    $basePath . '/storage/logs',
    $basePath . '/bootstrap/cache',
];

foreach ($dirs as $dir) {
    if (!is_dir($dir)) {
        if (mkdir($dir, 0775, true)) {
            printOk("Tạo: " . str_replace($basePath, '', $dir));
        } else {
            printErr("Không tạo được: " . str_replace($basePath, '', $dir));
        }
    } else {
        printInfo("Đã có: " . str_replace($basePath, '', $dir));
    }
}

// Chmod
@chmod($basePath . '/storage', 0775);
@chmod($basePath . '/bootstrap/cache', 0775);
foreach (new RecursiveIteratorIterator(new RecursiveDirectoryIterator($basePath . '/storage')) as $item) {
    @chmod($item, 0775);
}
printOk("Đã cấp quyền 775 cho storage/ và bootstrap/cache/");
endStep();

// ============================================================
// STEP 1: Kiểm tra & Cài Composer
// ============================================================
printStep(1, "Kiểm tra & Cài Composer");

$composerPath = $basePath . '/composer.phar';
$hasVendor = is_dir($basePath . '/vendor') && file_exists($basePath . '/vendor/autoload.php');

if ($hasVendor) {
    printOk("Thư mục vendor/ đã tồn tại — bỏ qua cài Composer");
    endStep();
} else {
    // Tải composer.phar
    if (!file_exists($composerPath)) {
        printInfo("Đang tải composer.phar từ getcomposer.org...");
        $composerInstaller = file_get_contents('https://getcomposer.org/installer');
        if ($composerInstaller === false) {
            printErr("Không tải được Composer. Kiểm tra allow_url_fopen trong php.ini");
            printWarn("Cách thay thế: Tải composer.phar từ https://getcomposer.org/download/ rồi upload vào thư mục gốc của project");
            endStep();
        } else {
            file_put_contents($basePath . '/composer-setup.php', $composerInstaller);
            $homeDir = getenv('HOME') ?: '/home/jmvvirzghosting';
            @mkdir($basePath . '/.composer', 0775, true);
            global $phpBin;
            $result = runCmd("HOME={$homeDir} COMPOSER_HOME={$basePath}/.composer {$phpBin} " . escapeshellarg($basePath . '/composer-setup.php') . " --install-dir=" . escapeshellarg($basePath) . " --filename=composer.phar");
            @unlink($basePath . '/composer-setup.php');

            if (file_exists($composerPath)) {
                printOk("Đã tải composer.phar thành công");
            } else {
                printErr("Không cài được Composer: " . $result['output']);
                endStep();
            }
        }
    } else {
        printOk("composer.phar đã tồn tại");
    }

    // Chạy composer install
    if (file_exists($composerPath)) {
        printInfo("Đang chạy composer install... (có thể mất 3-10 phút)");
        flush(); ob_flush();

        // Set HOME cho Composer (bắt buộc trên shared hosting)
        $homeDir = getenv('HOME') ?: '/home/jmvvirzghosting';
        putenv("HOME={$homeDir}");
        putenv("COMPOSER_HOME={$basePath}/.composer");
        @mkdir($basePath . '/.composer', 0775, true);

        global $phpBin;
        $result = runCmd("HOME={$homeDir} COMPOSER_HOME={$basePath}/.composer {$phpBin} " . escapeshellarg($composerPath) . " install --no-dev --optimize-autoloader --no-interaction --working-dir=" . escapeshellarg($basePath));

        if (is_dir($basePath . '/vendor') && file_exists($basePath . '/vendor/autoload.php')) {
            printOk("Composer install thành công!");
            echo "<pre style='max-height:200px;overflow:auto;background:#0d1117;padding:10px;border-radius:4px;font-size:12px;'>" . htmlspecialchars($result['output']) . "</pre>";
        } else {
            printErr("Composer install thất bại!");
            echo "<pre style='color:#ff4444;'>" . htmlspecialchars($result['output']) . "</pre>";
            printWarn("Thử chạy trên SSH: cd " . $basePath . " && php composer.phar install --no-dev");
        }
    }
    endStep();
}

// Kiểm tra vendor tồn tại trước khi tiếp
if (!file_exists($basePath . '/vendor/autoload.php')) {
    echo "<div class='box'><span class='err'>❌ DỪNG LẠI: Không có vendor/autoload.php</span><br>";
    echo "Bạn cần cài Composer trước. Xem hướng dẫn phía trên.</div>";
    echo "</body></html>";
    exit;
}

// ============================================================
// Load Laravel
// ============================================================
require $basePath . '/vendor/autoload.php';
$app = require_once $basePath . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

function runArtisan($kernel, $command, $params = []) {
    try {
        $exitCode = $kernel->call($command, $params);
        $output = Artisan::output();
        return ['code' => $exitCode, 'output' => $output];
    } catch (Exception $e) {
        return ['code' => 1, 'output' => $e->getMessage()];
    }
}

use Illuminate\Support\Facades\Artisan;

// ============================================================
// STEP 2: Generate APP_KEY
// ============================================================
printStep(2, "Tạo APP_KEY");
$envContent = file_get_contents($basePath . '/.env');
if (strpos($envContent, 'APP_KEY=base64:') !== false) {
    printOk("APP_KEY đã tồn tại — bỏ qua");
} else {
    $r = runArtisan($kernel, 'key:generate', ['--force' => true]);
    $r['code'] === 0 ? printOk("Tạo APP_KEY thành công") : printErr("Lỗi: " . $r['output']);
}
endStep();

// ============================================================
// STEP 3: Chạy Migration
// ============================================================
printStep(3, "Chạy Migration (tạo bảng database)");
$r = runArtisan($kernel, 'migrate', ['--force' => true]);
if ($r['code'] === 0) {
    printOk("Migration thành công!");
    echo "<pre style='max-height:200px;overflow:auto;background:#0d1117;padding:10px;border-radius:4px;font-size:12px;'>" . htmlspecialchars($r['output']) . "</pre>";
} else {
    printErr("Migration thất bại!");
    echo "<pre style='color:#ff4444;'>" . htmlspecialchars($r['output']) . "</pre>";
    printWarn("Kiểm tra lại thông tin DB_HOST, DB_DATABASE, DB_USERNAME, DB_PASSWORD trong .env");
}
endStep();

// ============================================================
// STEP 4: Seed dữ liệu
// ============================================================
printStep(4, "Seed dữ liệu mặc định (admin, modules, roles...)");
$r = runArtisan($kernel, 'db:seed', ['--force' => true]);
if ($r['code'] === 0) {
    printOk("Seed thành công!");
    echo "<pre style='max-height:150px;overflow:auto;background:#0d1117;padding:10px;border-radius:4px;font-size:12px;'>" . htmlspecialchars($r['output']) . "</pre>";
} else {
    printErr("Seed thất bại: " . $r['output']);
}
endStep();

// ============================================================
// STEP 5: Storage Link
// ============================================================
printStep(5, "Tạo Storage Link");
$r = runArtisan($kernel, 'storage:link');
$r['code'] === 0 ? printOk("Storage link tạo thành công") : printWarn("Storage link: " . $r['output']);
endStep();

// ============================================================
// STEP 6: Tối ưu hóa
// ============================================================
printStep(6, "Tối ưu hóa (cache config, routes, views)");
$r = runArtisan($kernel, 'config:cache');
$r['code'] === 0 ? printOk("Config cached") : printWarn("Config cache: " . $r['output']);

$r = runArtisan($kernel, 'route:cache');
$r['code'] === 0 ? printOk("Routes cached") : printWarn("Route cache: " . $r['output']);

$r = runArtisan($kernel, 'view:cache');
$r['code'] === 0 ? printOk("Views cached") : printWarn("View cache: " . $r['output']);
endStep();

// ============================================================
// KẾT QUẢ
// ============================================================
echo "<div class='box' style='border-color:#00ff88;background:#0a2e1a;'>";
echo "<h2 style='color:#00ff88;margin-top:0;'>✅ THIẾT LẬP HOÀN TẤT!</h2>";
echo "<br>";
echo "<strong style='color:#ffaa00;'>🔐 Tài khoản Admin:</strong><br>";
echo "&nbsp;&nbsp;&nbsp;Username: <strong>admin</strong><br>";
echo "&nbsp;&nbsp;&nbsp;Mật khẩu: <strong>CdYhn@2024!</strong><br>";
echo "&nbsp;&nbsp;&nbsp;<em>(Sẽ yêu cầu đổi mật khẩu lần đầu đăng nhập)</em><br><br>";
echo "<strong style='color:#ff4444;'>⚠️ QUAN TRỌNG:</strong><br>";
echo "&nbsp;&nbsp;&nbsp;1. XÓA FILE <code>deploy.php</code> NGAY BÂY GIỜ!<br>";
echo "&nbsp;&nbsp;&nbsp;2. Xóa file <code>composer.phar</code> nếu có<br>";
echo "&nbsp;&nbsp;&nbsp;3. Truy cập: <a href='/' style='color:#667eea;'>https://cms.caodangyhanoi.edu.vn</a><br>";
echo "</div>";

echo "</body></html>";
