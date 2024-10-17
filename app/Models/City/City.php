<?php

namespace App\Models\City;

use App\Models\Country\Country;
use Astrotomic\Translatable\Translatable;
use Illuminate\Database\Eloquent\Concerns\HasTimestamps;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Astrotomic\Translatable\Contracts\Translatable as TranslatableContract;
use Spatie\Translatable\HasTranslations;

class City extends Model implements TranslatableContract
{
    use HasFactory, Translatable ,HasTimestamps;
    protected $guarded = ['created_at'];
    public $translatedAttributes = ['name'];
    public $with = ['translations'];

    public function country(){
        return $this->belongsTo(Country::class);
    }
}
