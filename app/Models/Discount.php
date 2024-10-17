<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Discount extends Model
{
    /** @use HasFactory<\Database\Factories\DiscountFactory> */
    use HasFactory;

    protected $fillable = ['room_type_id', 'name', 'percentage', 'start_date', 'end_date'];


    public function type()
    {
        return $this->belongsTo(RoomType::class, 'room_type_id');
    }

    public function getStatusAttribute()
    {
        $start = Carbon::createFromDate($this->start_date);
        $end = Carbon::createFromDate($this->end_date);
        if(Carbon::now()->between($start, $end)){
           return 'active';
        }
        else{
            return 'inactive';
            
        }
}
}
