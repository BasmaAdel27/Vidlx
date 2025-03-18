<?php

namespace App\Models;

use App\Helpers\MainHelper;
use App\Http\Filters\Filterable;
use App\Http\Filters\UserFilter;
use App\Models\City\City;
use App\Models\Country\Country;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;
use Spatie\MediaLibrary\MediaCollections\Models\Media;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\MediaLibrary\HasMedia;
use Spatie\Image\Enums\Fit;


class User extends Authenticatable implements HasMedia
{
    use HasRoles, HasFactory, Notifiable, HasApiTokens, InteractsWithMedia, Filterable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $guarded = [
    ];

    /**
     * The attributes that should be hidden for arrays.
     *
     * @var array
     */
    protected $hidden = [
        'password',
        'remember_token',
        'two_factor_recovery_codes',
        'two_factor_secret',
    ];

    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    /**
     * The accessors to append to the model's array form.
     *
     * @var array
     */
    /*protected $appends = [
        'profile_photo_url',
    ];*/

    const CLIENT = 'client';   // new order
    const CREATOR = 'creator';  // content creator is creating the order
    const EDITOR = 'editor';  // content creator is creating the order
    const ADMIN = 'admin';

    const TYPES = [self::CLIENT, self::CREATOR, self::EDITOR, self::ADMIN];

    protected $filter = UserFilter::class;

    public function createdOrders()
    {
        return $this->hasMany(Order::class, 'creator_id');
    }
    function calculateAge($birthDate)
    {
        $birthDate = Carbon::parse($birthDate);
        return $birthDate->diffInYears(Carbon::now());
    }

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('videos'); // Change 'videos' to your specific collection name
    }

    public function userWallet()
    {
        return $this->hasOne(UserWallet::class, 'user_id');
    }

    public function creatorWallet()
    {
        return $this->hasOne(CreatorWallet::class, 'user_id');
    }

    public function country()
    {
        return $this->belongsTo(Country::class);
    }

    public function city()
    {
        return $this->belongsTo(City::class);
    }

    public function creator()
    {
        return $this->hasOne(Creator::class);
    }

    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    public function getUserAvatar($type = "thumb")
    {
        if ($this->avatar == null)
            return env('DEFAULT_IMAGE_AVATAR');
        else
            return env("STORAGE_URL") . '/' . \MainHelper::get_conversion($this->avatar, $type);
    }


    public function getCreatorAvatar()
    {
        $this->getFirstMediaUrl('avatar');
    }


    public function scopeWithoutTimestamps()
    {
        $this->timestamps = false;
        return $this;
    }

    public function contacts()
    {
        return $this->hasMany(\App\Models\Contact::class);
    }

    public function articles()
    {
        return $this->hasMany(\App\Models\Article::class);
    }

    public function comments()
    {
        return $this->hasMany(\App\Models\ArticleComment::class);
    }

    public function traffics()
    {
        return $this->hasMany(\App\Models\RateLimit::class);
    }

    public function logs()
    {
        return $this->hasMany(\App\Models\RateLimitDetail::class, 'user_id');
    }

    public function report_errors()
    {
        return $this->hasMany(\App\Models\ReportError::class);
    }

    public function registerMediaConversions(Media $media = null): void
    {
        $this
            ->addMediaConversion('tiny')
            ->fit(Fit::Max, 120, 120)
            ->width(120)
            ->format('webp')
            ->nonQueued();

        $this
            ->addMediaConversion('thumb')
            ->fit(Fit::Max, 350, 1000)
            ->width(350)
            ->format('webp')
            ->nonQueued();

        $this
            ->addMediaConversion('original')
            ->fit(Fit::Max, 1200, 10000)
            ->width(1200)
            ->format('webp')
            ->nonQueued();

    }

    public function is_online()
    {
        if ($this->last_activity < \Carbon::now()->subMinutes(10)->format('Y-m-d H:i:s'))
            return 0;
        return 1;
        //return $this->last_activity;
    }


    public function item_seens()
    {
        return $this->hasMany(\App\Models\ItemSeen::class, 'type_id', 'id')->where('type', "USER");
    }


    public function getFavorites(): BelongsTo
    {
        return Favorite::where('user_id', $this->id)->get();
    }
}
