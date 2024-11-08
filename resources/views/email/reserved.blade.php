<x-mail::message>
    Dear {{$booking->user->name}},
    <p>We are delighted to confirm your reservation at {{env('APP_NAME')}}! 🌟 Your reservation details are as follows:</p>
    <p><strong>Reservation Details:</strong></p>
    <ul>
        <li>Reservation Number: {{$booking->reservationNumber}}</li>
        <li>Guest Name: {{$booking->user->name}}</li>
        <li>Check-in Date: {{$booking->check_in}}</li>
        <li>Check-out Date: {{$booking->check_out}}</li>
        <li>Room: {{$booking->room->name}}</li>
        <li>Number of Guests: {{$booking->no_of_guests}}</li>
    </ul>
    <p><strong>Hotel Information:</strong></p>
    <ul>
        <li>Hotel Name: MFM Guest House</li>
        <li>Address: [Hotel Address]</li>
        <li>Contact: [Hotel Phone Number / Email Address]</li>
    </ul>
    <p>Please note that no payment has been made yet. 
        You can complete your payment upon arrival or via your dashboard before check-in.</p>
    <p>Should you need to modify or cancel your reservation, or if you have any questions about your stay, 
        please don't hesitate to reach out to us at [Hotel Contact Information]</p>.
   <p>We look forward to welcoming you soon at {{env('APP_NAME')}}.</p>
    
   <p>You can view your booking details by clicking the button below</p>
<x-mail::button :url="route('dashboard')" >
Go to Dashboard
</x-mail::button>

Warm Regards,<br>
{{ config('app.name') }}
</x-mail::message>
