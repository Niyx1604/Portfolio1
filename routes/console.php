<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('certificates:migrate', function () {
    $disk = Storage::disk('public');
    $srcDir = public_path('certificates');
    $dstDir = $disk->path('certificates');
    if (! is_dir($srcDir)) {
        $this->warn('No legacy directory found at '.$srcDir);

        return 0;
    }
    if (! is_dir($dstDir)) {
        $disk->makeDirectory('certificates');
    }

    $backupDir = storage_path('backups/certificates_'.date('Ymd_His'));
    @mkdir($backupDir, 0775, true);

    $allowed = ['png', 'jpg', 'jpeg', 'webp', 'gif', 'pdf'];
    $moved = 0;
    $backedUp = 0;
    $updated = 0;
    $errors = 0;
    foreach (scandir($srcDir) as $name) {
        if ($name === '.' || $name === '..') {
            continue;
        }
        $full = $srcDir.DIRECTORY_SEPARATOR.$name;
        if (! is_file($full)) {
            continue;
        }
        $ext = strtolower(pathinfo($full, PATHINFO_EXTENSION));
        if (! in_array($ext, $allowed, true)) {
            continue;
        }
        $base = pathinfo($full, PATHINFO_FILENAME);

        $safeBase = Str::slug($base, '-');
        $destName = $safeBase.'.'.$ext;
        $destPath = $dstDir.DIRECTORY_SEPARATOR.$destName;

        $okBackup = @copy($full, $backupDir.DIRECTORY_SEPARATOR.$name);
        if ($okBackup) {
            $backedUp++;
        }

        $okMove = @copy($full, $destPath);
        if (! $okMove) {
            $this->error('Failed moving '.$name);
            $errors++;

            continue;
        }
        $srcHash = @hash_file('sha1', $full);
        $dstHash = @hash_file('sha1', $destPath);
        if ($srcHash && $dstHash && $srcHash === $dstHash) {
            @unlink($full);
            $moved++;
        } else {
            $this->error('Checksum mismatch for '.$name);
            $errors++;
        }

        if (Schema::hasTable('certifications')) {
            $size = @filesize($destPath) ?: 0;
            $mtime = @filemtime($destPath) ?: time();
            DB::table('certifications')->updateOrInsert(
                ['original_filename' => $name],
                [
                    'name' => $base,
                    'path' => 'certificates/'.$destName,
                    'thumbnail_path' => 'certificates/_thumbs/'.$safeBase.'.jpg',
                    'ext' => $ext,
                    'size' => $size,
                    'mtime' => $mtime,
                    'updated_at' => now(),
                    'created_at' => now(),
                ]
            );
            $updated++;
        }
    }

    $this->info('Backup files: '.$backedUp);
    $this->info('Moved files: '.$moved);
    if ($updated) {
        $this->info('DB records updated: '.$updated);
    }
    if ($errors) {
        $this->warn('Errors: '.$errors);
    }

    return 0;
})->purpose('Move legacy public/certificates files into storage/app/public/certificates with backup');

Artisan::command('certificates:publish', function () {
    $srcDir = base_path('assets/certificates');
    $dstDir = public_path('images/certificates');
    $allowed = ['png', 'jpg', 'jpeg', 'webp', 'gif'];
    if (! is_dir($srcDir)) {
        $this->error('Source directory not found: '.$srcDir);

        return 1;
    }
    @mkdir($dstDir, 0775, true);
    $copied = 0;
    $skipped = 0;
    $errors = 0;
    foreach (scandir($srcDir) as $name) {
        if ($name === '.' || $name === '..') {
            continue;
        }
        $src = $srcDir.DIRECTORY_SEPARATOR.$name;
        if (! is_file($src)) {
            $skipped++;

            continue;
        }
        $ext = strtolower(pathinfo($src, PATHINFO_EXTENSION));
        if (! in_array($ext, $allowed, true)) {
            $skipped++;

            continue;
        }
        $dst = $dstDir.DIRECTORY_SEPARATOR.$name;
        try {
            if (! @copy($src, $dst)) {
                $errors++;
            } else {
                $copied++;
            }
        } catch (\Throwable $e) {
            $errors++;
        }
    }
    if ($copied > 0) {
        $this->info('Copied '.$copied.' files');
    }
    if ($skipped > 0) {
        $this->warn('Skipped '.$skipped.' files');
    }
    if ($errors > 0) {
        $this->error('Errors: '.$errors);
    }

    return $errors === 0 ? 0 : 1;
})->purpose('Copy certificate images from assets to public/images/certificates');

Artisan::command('backups:migrate', function () {
    $srcRoot = storage_path('app/backup');
    $dstRoot = storage_path('backups');
    if (! is_dir($srcRoot)) {
        $this->info('No legacy backup directory found');

        return 0;
    }
    @mkdir($dstRoot, 0775, true);
    $moved = 0;
    $errors = 0;
    foreach (scandir($srcRoot) as $entry) {
        if ($entry === '.' || $entry === '..') {
            continue;
        }
        $src = $srcRoot.DIRECTORY_SEPARATOR.$entry;
        $dst = $dstRoot.DIRECTORY_SEPARATOR.$entry;
        if (is_dir($src)) {
            @mkdir($dst, 0775, true);
            foreach (scandir($src) as $f) {
                if ($f === '.' || $f === '..') {
                    continue;
                }
                $s = $src.DIRECTORY_SEPARATOR.$f;
                $d = $dst.DIRECTORY_SEPARATOR.$f;
                try {
                    if (! @rename($s, $d)) {
                        @copy($s, $d) ? $moved++ : $errors++;
                    } else {
                        $moved++;
                    }
                } catch (\Throwable $e) {
                    $errors++;
                }
            }
        } elseif (is_file($src)) {
            try {
                if (! @rename($src, $dst)) {
                    @copy($src, $dst) ? $moved++ : $errors++;
                } else {
                    $moved++;
                }
            } catch (\Throwable $e) {
                $errors++;
            }
        }
    }
    $this->info('Moved items: '.$moved);
    if ($errors) {
        $this->warn('Errors: '.$errors);
    }

    return $errors ? 1 : 0;
})->purpose('Move legacy backups from storage/app/backup to storage/backups');
