<?php

namespace App\Models\Country;

use App\Models\City\City;
use Astrotomic\Translatable\Contracts\Translatable as TranslatableContract;
use Astrotomic\Translatable\Translatable;
use Illuminate\Database\Eloquent\Concerns\HasTimestamps;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Country extends Model implements TranslatableContract
{
    use HasFactory, Translatable, HasTimestamps;

    protected $guarded = ['created_at'];
    public $translatedAttributes = ['name'];
    protected $fillable = ['code', 'emoji','phone_code'];

    public $with = ['translations'];

    public function cities()
    {
        return $this->hasMany(City::class);
    }

}
