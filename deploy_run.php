<?php
/**
 * DEPLOY RUNNER — Chạy trên hosting sau khi giải nén ZIP
 * cd ~/public_html && php deploy_run.php
 * XÓA FILE SAU KHI CHẠY XONG!
 */
echo "========================================\n🚀 DEPLOY GĐ3 — Module Đào tạo — CMS CĐYHN\n========================================\n\n";
if (!file_exists(__DIR__ . '/artisan')) { die("❌ Không tìm thấy artisan!\n"); }

$commands = [
    ['1. Xóa config cache', 'php artisan config:clear'],
    ['2. Xóa route cache', 'php artisan route:clear'],
    ['3. Xóa view cache', 'php artisan view:clear'],
    ['4. Chạy migration', 'php artisan migrate --force'],
    ['5. Tạo config cache', 'php artisan config:cache'],
    ['6. Tạo route cache', 'php artisan route:cache'],
    ['7. Tạo view cache', 'php artisan view:cache'],
];
$hasError = false;
foreach ($commands as $step) {
    echo "📌 {$step[0]}...\n";
    $output = []; $code = 0;
    exec('cd ' . escapeshellarg(__DIR__) . ' && ' . $step[1] . ' 2>&1', $output, $code);
    $out = implode("\n   ", $output);
    if ($code === 0) { echo "   ✅ {$out}\n\n"; }
    else { echo "   ❌ LỖI (code: {$code})\n   {$out}\n\n"; $hasError = true; if (str_contains($step[1], 'migrate')) break; }
}
echo "========================================\n";
echo $hasError ? "⚠️ Deploy có lỗi!\n" : "🎉 DEPLOY GĐ3 THÀNH CÔNG!\nhttps://cms.caodangyhanoi.edu.vn\n";
echo "\n🔒 XÓA FILE: rm deploy_run.php\n========================================\n";
