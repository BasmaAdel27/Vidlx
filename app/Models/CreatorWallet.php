<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasTimestamps;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CreatorWallet extends Model
{
    use HasFactory ,HasTimestamps;
 protected $guarded=[];
    public function user(){
        return $this->belongsTo(User::class);
    }

}
