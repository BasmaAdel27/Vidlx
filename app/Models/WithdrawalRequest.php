<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasTimestamps;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WithdrawalRequest extends Model
{
    use HasFactory,HasTimestamps;

    protected $guarded = [];

    const PENDING = 'pending';   // new order
    const ACCEPTED = 'accepted';  // content creator is creating the order
    const CANCELED = 'canceled';  // video editor is editing the order
    const DECLINED = 'declined';
    const STATUSES = [self::DECLINED, self::PENDING, self::ACCEPTED, self::CANCELED];


    public function user()
    {
        return $this->belongsTo(User::class);
    }

}
