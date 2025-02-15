<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasTimestamps;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Creator extends Model
{
    use HasFactory, HasTimestamps;

    protected $guarded = [];


    protected $casts = [
        'filming_locations' => 'array'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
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

    public function isFavorite($creator_id){
        return Favorite::where('user_id', auth()->id())->where('creator_id', $creator_id)->exists();
    }
}
