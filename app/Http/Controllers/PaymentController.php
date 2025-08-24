<?php

namespace App\Http\Controllers;

use App\Jobs\BookingJob;
use App\Models\Booking;
use App\Models\Financials;
use App\Models\Order;
use App\Models\Request as ModelsRequest;
use App\Models\Service;
use App\Models\Transaction;
use App\Models\User;
use App\Notifications\BookingNotification;
use App\Service\PaymentService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Notification;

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

            //send email
            BookingJob::dispatch($booking);
            $notif = [
                'notification' => 'Room has been booked.',
                'url' => route('admin.frontdesk')
            ];
            Notification::send(User::role(['admin', 'front desk'])->get(), new BookingNotification($notif));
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
            $transaction = Transaction::create([
                'transaction_no' => 'OR'.rand(0,10000),
                'user_id' => $order->user_id,
                'room_id' => $order->room_id,
                'type' => 'orders',
                'description' => 'Order for '.$order->item->name,
                'amount' => $order->amount_paid

            ]);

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

    public function saveServicePayment(Request $request, ModelsRequest $service, $redirect) {
        $redirect = Crypt::decrypt( $redirect );
        $status = $request->status;

        //if payment is successful
        if ($status ==  'successful') {
        
            $paymentService = new PaymentService();
            $data = $paymentService->verifyTransaction($request->tx_ref);

            //check txref in db and update status
            $txref = $data['data']['tx_ref'];
            $request = ModelsRequest::where('txref', $txref)->first();
            $request->status = 'paid';
            $request->order_status = 'pending';
            $request->save();
            $transaction = Transaction::create([
                'transaction_no' => 'SE'.rand(0,10000),
                'user_id' => $request->user_id,
                'room_id' => $request->room_id,
                'type' => 'services',
                'description' => 'Request for '.$request->service->name,
                'amount' => $request->amount_paid

            ]);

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
