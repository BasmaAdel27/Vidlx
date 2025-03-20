<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasTimestamps;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Image\Enums\Fit;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

class Order extends Model implements HasMedia
{
    use HasFactory, HasTimestamps, InteractsWithMedia;

    protected $guarded = [];
    const NEW = 'new';   // new order
    const CREATING = 'creating';  // content creator is creating the order
    const EDITING = 'editing';  // video editor is editing the order
    const DELIVERED = 'delivered';  // customer has delivered the order
    const DECLINED = 'declined';
    const CANCELED = 'canceled';
    const ACCEPTED = 'accepted';
    const COMPLETED = 'completed';
    const MODIFY = 'modify';
    const STATUSES = [self::DECLINED, self::NEW, self::ACCEPTED
        , self::CREATING, self::EDITING, self::DELIVERED, self::CANCELED ,self::COMPLETED ,self::MODIFY];


    const ANNOUNCEMENT = 'announcement';
    const REVIEW = 'review';
    const PRODUCT_SHOW = 'product_show';

    const VIDEO_TYPES = [self::PRODUCT_SHOW, self::REVIEW, self::ANNOUNCEMENT];

    public function getProductFile($type = 'original')
    {
        if ($this->product_file == null)
            return env('DEFAULT_IMAGE');
        else
            return env("STORAGE_URL") . '/' . \MainHelper::get_conversion($this->product_file, $type);
    }

    public function getProductLogo($type = 'thumb')
    {
        // If product logo is null, return the default image
        if ($this->product_logo == null) {
            return env('DEFAULT_IMAGE');
        }

        // If product_logo is a Media object, use its getUrl() method
        if (is_object($this->product_logo) && method_exists($this->product_logo, 'getUrl')) {
            // If the type is 'original', return the original image URL without conversion
            if ($type == 'original') {
                return env("STORAGE_URL") . '/' . $this->product_logo->getUrl(); // Get the original file URL
            }

            // Handle conversions for other types like 'thumb', 'tiny', etc.
            $conversionUrl = \MainHelper::get_conversion($this->product_logo, $type);
            return env("STORAGE_URL") . '/' . $conversionUrl;
        }

        // If it's a string (i.e., the file path is stored as a string)
        // Just return the string URL path directly
        return env("STORAGE_URL") . '/' . $this->product_logo;
    }



    public function registerMediaConversions(Media $media = null): void
    {
        $this
            ->addMediaConversion('tiny')
            ->fit(Fit::Max, 120, 120)
            ->width(120)
            ->nonQueued();

        $this
            ->addMediaConversion('thumb')
            ->fit(Fit::Max, 350, 1000)
            ->width(350)
            ->nonQueued();

        $this
            ->addMediaConversion('original')
            ->fit(Fit::Max, 1200, 10000)
            ->width(1200)
            ->nonQueued();
    }



    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'creator_id');
    }

    public function editor()
    {
        return $this->belongsTo(User::class, 'editor_id');
    }

    public static function getOrders($status)
    {
        return self::where('status', $status)->get();
    }
}
