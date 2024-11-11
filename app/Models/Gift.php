<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasTimestamps;
use Illuminate\Database\Eloquent\Model;

class Gift extends Model
{
    use HasTimestamps;

    protected $guarded = [];


    public function user(){
        return $this->belongsTo(User::class)->where('type','client');
    }
    public function creator(){
        return $this->belongsTo(User::class)->where('type','creator');
    }


}
