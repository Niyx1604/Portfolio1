<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\Artisan;
use Tests\TestCase;

class CertificatesMigrationTest extends TestCase
{
    public function test_migration_moves_files_and_creates_backup(): void
    {
        $srcDir = public_path('certificates');
        @mkdir($srcDir, 0775, true);
        $srcFile = $srcDir.DIRECTORY_SEPARATOR.'Legacy Name.png';
        file_put_contents($srcFile, 'binary');

        Artisan::call('certificates:migrate');

        $dstDir = storage_path('app/public/certificates');
        $this->assertDirectoryExists($dstDir);

        $found = false;
        foreach (scandir($dstDir) as $name) {
            if ($name === '.' || $name === '..') {
                continue;
            }
            if (str_contains($name, 'legacy-name') && str_ends_with($name, '.png')) {
                $found = true;
            }
        }
        $this->assertTrue($found, 'Destination file with slugged name not found');

        $this->assertFileDoesNotExist($srcFile, 'Source file should be removed after move');

        $backupRoot = storage_path('backups');
        $this->assertDirectoryExists($backupRoot);
        $hasBackup = false;
        foreach (scandir($backupRoot) as $d) {
            if ($d === '.' || $d === '..') {
                continue;
            }
            if (is_dir($backupRoot.DIRECTORY_SEPARATOR.$d)) {
                $hasBackup = true;
            }
        }
        $this->assertTrue($hasBackup, 'Backup directory was not created');
    }
}
