<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasTimestamps;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory, HasTimestamps;

    const NEW = 'new';   // new order
    const CREATING = 'creating';  // content creator is creating the order
    const EDITING = 'editing';  // video editor is editing the order
    const DELIVERED = 'delivered';  // customer has delivered the order
    const DECLINED = 'declined';
    const STATUSES = [self::DECLINED, self::NEW, self::CREATING, self::EDITING, self::DELIVERED];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
    public function creator()
    {
        return $this->belongsTo(Creator::class,'user_id');
    }
}
