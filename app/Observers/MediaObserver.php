<?php

namespace App\Observers;

use Spatie\MediaLibrary\MediaCollections\Models\Media;
use Illuminate\Support\Facades\Log;

class MediaObserver
{
    public function created(Media $media)
    {
        $this->fixPermissions($media);
    }

    public function updated(Media $media)
    {
        $this->fixPermissions($media);
    }

    private function fixPermissions(Media $media)
    {
        $path = $media->getPath();
        $directory = dirname($path);

        if (!file_exists($directory)) {
            if (!mkdir($directory, 0755, true) && !is_dir($directory)) {
                throw new \RuntimeException(sprintf('Directory "%s" was not created', $directory));
            }
        }

        chmod($directory, 0755); // Fix directory permissions
        if (file_exists($path)) {
            chmod($path, 0644); // Fix file permissions
        } else {
            Log::warning("Media file not found: " . $path);
        }
    }
}
