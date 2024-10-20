<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Request extends Model
{
    use HasFactory;

    protected $fillable = ['room_id', 'user_id', 'service_id', 'quantity', 'amount_paid',
    'txref', 'status', 'order_status', 'description'];

public function room()
{
    return $this->belongsTo(Room::class);
}

public function user()
{
    return $this->belongsTo(User::class);
}


public function service()
{
    return $this->belongsTo(Service::class, 'service_id')->withTrashed();
}
}
