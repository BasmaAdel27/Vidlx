<?php

namespace App\Observers;

use Spatie\MediaLibrary\MediaCollections\Models\Media;

class MediaObserver
{
    public function created(Media $media)
    {
        $path = $media->getPath();
        $directory = dirname($path);

        if ($path && !file_exists($directory)) {
            if (!mkdir($directory, 0755, true) && !is_dir($directory)) {
                throw new \RuntimeException(sprintf('Directory "%s" was not created', $directory));
            }
        }
        // Explicitly set correct permissions
        chmod($directory, 0755);
    }

    public function updated(Media $media)
    {
        $path = $media->getPath();
        $directory = dirname($path);

        if ($path && !file_exists($directory)) {
            if (!mkdir($directory, 0755, true) && !is_dir($directory)) {
                throw new \RuntimeException(sprintf('Directory "%s" was not created', $directory));
            }
        }
        // Explicitly set correct permissions
        chmod($directory, 0755);
    }
}
