<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Room extends Model
{
    /** @use HasFactory<\Database\Factories\RoomFactory> */
    use HasFactory, SoftDeletes;

    protected $fillable = ['room_type_id', 'name', 'room_no', 'price', 'facility', 
        'capacity', 'description', 'gender', 'status'];

    public function type()
    {
        return $this->belongsTo(RoomType::class, 'room_type_id');
    }


    public function images()
    {
        return $this->hasMany(RoomImages::class);
    }

    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }

    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    public function reviews()
    {
        return $this->hasMany(Review::class);
    }
    
     /**
     * Scope a query to only include available rooms.
     */
    public function scopeAvailable(Builder $query): void
    {
        $query->where('status', 'available');
    }

    /**
     * Scope a query to only include occupied rooms.
     */
    public function scopeOccupied(Builder $query): void
    {
        $query->whereIn('status', ['booked']);
    }

    public function isAvailable($startDate, $endDate, $user=null)
    {
        $query = Booking::where('room_id', $this->id)
            ->where(function ($query) use ($startDate, $endDate) {
                $query->whereBetween('check_in', [$startDate, $endDate])
                        ->orWhereBetween('check_out', [$startDate, $endDate])
                        ->orWhere(function ($query) use ($startDate, $endDate) {
                            $query->where('check_in', '<=', $startDate)
                                ->where('check_out', '>=', $endDate);
                        });
            });
        if ($user) {
            $query = $query->where('user_id', '<>', $user);
        }
        return !$query->exists();
    }

    public function getBookings($startDate, $endDate)
    {
        return Booking::where('room_id', $this->id)
            ->where(function ($query) use ($startDate, $endDate) {
                $query->whereBetween('check_in', [$startDate, $endDate])
                        ->orWhereBetween('check_out', [$startDate, $endDate])
                        ->orWhere(function ($query) use ($startDate, $endDate) {
                            $query->where('check_in', '<=', $startDate)
                                ->where('check_out', '>=', $endDate);
                        });
            })
            ->get();
    }


}


