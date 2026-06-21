<?php
$target = dirname(__DIR__) . '/storage/app/public';
$link   = __DIR__ . '/storage';

if (is_link($link)) {
    echo '✅ Symlink sudah ada!<br>';
    echo 'Target: ' . readlink($link);
} elseif (file_exists($link)) {
    echo '⚠️ Folder storage sudah ada tapi bukan symlink. Coba hapus dulu folder public/storage.';
} else {
    if (symlink($target, $link)) {
        echo '✅ Berhasil! Storage symlink dibuat.<br>';
        echo 'Target: ' . $target . '<br>';
        echo 'Link: ' . $link;
    } else {
        echo '❌ Gagal buat symlink. Coba via Terminal cPanel dengan perintah:<br>';
        echo '<code>php artisan storage:link</code>';
    }
}
