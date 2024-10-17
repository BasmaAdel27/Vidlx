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




}
