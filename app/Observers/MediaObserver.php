<?php

namespace App\Observers;

use Spatie\MediaLibrary\MediaCollections\Models\Media;

class MediaObserver
{
    public function creating(Media $media)
    {
        $path = $media->getPath(); // Ensure media path exists after creation
        if ($path && !file_exists(dirname($path))) {
            mkdir(dirname($path), 0755, true);
        }
    }
}
