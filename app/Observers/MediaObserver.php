<?php

namespace App\Observers;

use Spatie\MediaLibrary\MediaCollections\Models\Media;

class MediaObserver
{
    public function created(Media $media)
    {
        $this->setPermissions($media);
    }

    public function updated(Media $media)
    {
        $this->setPermissions($media);
    }

    private function setPermissions(Media $media)
    {
        $path = $media->getPath();
        $directory = dirname($path);

        if ($path && !file_exists($directory)) {
            if (!mkdir($directory, 0755, true) && !is_dir($directory)) {
                throw new \RuntimeException(sprintf('Directory "%s" was not created', $directory));
            }
        }

        // Ensure the correct permissions are set
        chmod($directory, 0755);
        chmod($path, 0644); // Ensure file itself is readable
    }
}
