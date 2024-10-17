<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class RoomType extends Model
{
    /** @use HasFactory<\Database\Factories\RoomTypeFactory> */
    use HasFactory, SoftDeletes;

    protected $fillable = ['name'];

    public function rooms()
    {
        return $this->hasMany(Room::class, 'room_type_id');
    }

    public function discounts()
    {
        return $this->hasMany(Discount::class, 'room_type_id');
    }

    public function activeDiscounts()
    {
        $today = Carbon::today()->toDateString();

        return $this->hasMany(Discount::class, 'room_type_id')
                    ->whereDate('start_date', '<=', $today)
                    ->whereDate('end_date', '>=', $today);

    }
    public function inactiveDiscounts()
    {
        $today = Carbon::today()->toDateString();

        return $this->hasMany(Discount::class, 'room_type_id')
                    ->whereDate('start_date', '>', $today)
                    ->orWhereDate('end_date', '<', $today);

    }
}
