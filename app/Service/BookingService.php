<?php

namespace App\Service;

use App\Jobs\BookingJob;
use App\Jobs\ReservedJob;
use App\Models\Booking;
use App\Models\Financials;
use App\Models\Transaction;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class BookingService
{
    /**
     * Reserve a room
     * @param array $data
     * @return bool
     */
    public function reserveRoom(array $data)
    {
        try{    
            DB::transaction(function () use ($data) {
                $booking = Booking::create($data + ['status' => 'reserved']);
                if($booking){
                    ReservedJob::dispatch($booking);
                }
            });
            return true;
        }catch(\Exception $e){
            return false;
        }
    }
    
    public function bookOffline(array $data)
    {
        try{
            DB::transaction(function () use ($data) {
                $booking = Booking::create($data + ['payment_status' => 'paid', 'status' => 'booked']);
                $today = Carbon::now();
                if($today->between(Carbon::parse($booking->check_in), Carbon::parse($booking->check_out))){
                     $booking->booked_status = 'checked-in';
                     $booking->checked_in_date = $today->toDateTimeString();
                     $booking->room->status = 'booked';
                     $booking->room->save();
        
                 } 
                $booking->save();
        
                $transaction = Transaction::create([
                    'transaction_no' => 'BO'.rand(1,10000),
                    'user_id' => $booking->user_id,
                    'room_id' => $booking->room_id,
                    'type' => 'booking',
                    'description' => 'Booking for '.$booking->room->name,
                    'amount' => $booking->amount_paid                
                ]);
        
                Financials::create([
                    'category' => 'booking',
                    'description' => 'Booking for '.$booking->room->name,
                    'amount' => $booking->amount_paid,
                    'date' => date('Y-m-d')      
                ]);
                BookingJob::dispatch($booking);

            });
            return true;
        }catch(\Exception $e){
            Log::error($e->getMessage());
            return false;
        }
    }
}
