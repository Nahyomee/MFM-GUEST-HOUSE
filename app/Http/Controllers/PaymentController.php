<?php

namespace App\Http\Controllers;

use App\Jobs\BookingJob;
use App\Models\Booking;
use App\Models\Order;
use App\Service\PaymentService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;

class PaymentController extends Controller
{
    
    public function saveBookingPayment(Request $request, Booking $booking, $redirect) {
        $redirect = Crypt::decrypt( $redirect );
        $status = $request->status;

        //if payment is successful
        if ($status ==  'successful') {
        
            $paymentService = new PaymentService();
            $data = $paymentService->verifyTransaction($request->tx_ref);

            //check txref in db and update status
            $txref = $data['data']['tx_ref'];
            $booking = Booking::where('txref', $txref)->first();
            $booking->payment_status = 'paid';
            $booking->status = 'booked';
            $today = Carbon::now();
            if($today->between(Carbon::parse($booking->check_in), Carbon::parse($booking->check_out))){
                 $booking->booked_status = 'checked-in';
                 $booking->checked_in_date = $today->toDateTimeString();
                 $booking->room->status = 'booked';
                 $booking->room->save();

             } 
            $booking->save();

            //send email
            BookingJob::dispatch($booking);
            flash()->success('Booking made successfully.');
            return redirect($redirect);

        }
        elseif ($status ==  'cancelled'){
            flash()->warning('Transaction cancelled by user.');
            return redirect($redirect);
        }
        else{
            flash()->error('Transaction failed.');
            return redirect($redirect);
        }
    }

    public function saveOrderPayment(Request $request, Order $order, $redirect) {
        $redirect = Crypt::decrypt( $redirect );
        $status = $request->status;

        //if payment is successful
        if ($status ==  'successful') {
        
            $paymentService = new PaymentService();
            $data = $paymentService->verifyTransaction($request->tx_ref);

            //check txref in db and update status
            $txref = $data['data']['tx_ref'];
            $order = Order::where('txref', $txref)->first();
            $order->status = 'paid';
            $order->order_status = 'pending';
            $order->save();
            $order->item->quantity -= $order->quantity;
            $order->item->save();

            flash()->success('Order made successfully.');
            return redirect($redirect);

        }
        elseif ($status ==  'cancelled'){
            flash()->warning('Transaction cancelled by user.');
            return redirect($redirect);
        }
        else{
            flash()->error('Transaction failed.');
            return redirect($redirect);
        }
    }
}
