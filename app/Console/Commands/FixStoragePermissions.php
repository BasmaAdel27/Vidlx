<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;

class FixStoragePermissions extends Command
{
    protected $signature = 'fix:storage-permissions';
    protected $description = 'Fix permissions for storage path';

    public function handle()
    {
        $path = storage_path();
        if (File::isDirectory($path)) {
            File::chmod($path, 0755);
            $this->info('Storage permissions fixed.');
        }
    }
}
