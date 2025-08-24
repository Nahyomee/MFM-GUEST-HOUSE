<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    /** @use HasFactory<\Database\Factories\BookingFactory> */
    use HasFactory;

    protected $fillable = ['user_id', 'room_id', 'id_type', 'id_no', 'check_in', 'check_out',
        'no_of_guests', 'discount', 'amount_paid', 'txref', 'status', 'payment_status', 'booked_status',
        'checked_in_date', 'checked_out_date', 'payment_method'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function room()
    {
        return $this->belongsTo(Room::class)->withTrashed();
    }

    public function getReservationNumberAttribute() {
        $prefix = '#RES'; 
        return $prefix . str_pad($this->id, 8, '0', STR_PAD_LEFT); // Pad ID with leading zeros
    }

    public function getNightsAttribute() {
        return Carbon::parse($this->check_in)->diffInDays(Carbon::parse($this->check_out));
    }

    public function scopeTodayCheckIn(Builder $query)
    {
        return $query->whereDate('check_in', Carbon::today()->toDateString());
    }

    public function scopeTodayCheckOut(Builder $query)
    {
        return $query->whereDate('check_out', Carbon::today()->toDateString());
    }

    public function scopeUnavailableRooms(Builder $query, $startDate, $endDate)
    {
        //check also for hostel type
        $rooms = Room::whereHas('type', function (Builder $query1) {
            $query1->where('name', 'like', 'hostel');
        })->pluck('id')->toArray();
        $query = $query->whereBetween('check_in', [$startDate, $endDate])
                        ->orWhereBetween('check_out', [$startDate, $endDate])
                        ->orWhere(function ($query) use ($startDate, $endDate) {
                            $query->where('check_in', '<=', $startDate)
                                ->where('check_out', '>=', $endDate);
                        });
        return $query->pluck('room_id')->toArray();
    }
}
