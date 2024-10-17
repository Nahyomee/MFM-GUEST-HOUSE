<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Housekeeping extends Model
{
    /** @use HasFactory<\Database\Factories\HousekeepingFactory> */
    use HasFactory;

    protected $fillable = ['room_id', 'task', 'description', 'staff_id', 'status'];

    public function room()
    {
        return $this->belongsTo(Room::class)->withTrashed();
    }

    public function staff()
    {
        return $this->belongsTo(Staff::class, 'staff_id');
    }
}
