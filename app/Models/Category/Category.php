<?php

namespace App\Models\Category;

use App\Models\User;
use Astrotomic\Translatable\Contracts\Translatable as TranslatableContract;
use Astrotomic\Translatable\Translatable;
use Illuminate\Database\Eloquent\Concerns\HasTimestamps;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;


class Category extends Model implements TranslatableContract
{
    use HasFactory , HasTimestamps ,Translatable;


    protected $guarded = ['created_at'];
    public $translatedAttributes = ['name'];
    protected $fillable = ['status'];

    public $with = ['translations'];

}
