<?php

namespace App\Models\FilmingLocation;

use Astrotomic\Translatable\Contracts\Translatable as TranslatableContract;
use Astrotomic\Translatable\Translatable;
use Illuminate\Database\Eloquent\Concerns\HasTimestamps;
use Illuminate\Database\Eloquent\Model;


class FilmingLocation extends Model implements TranslatableContract
{
    use Translatable,HasTimestamps;

    protected $guarded = ['created_at'];
    public $translatedAttributes = ['name'];
    protected $fillable = ['status'];

    public $with = ['translations'];

}
