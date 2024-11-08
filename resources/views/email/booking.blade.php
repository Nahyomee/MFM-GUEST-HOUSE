<x-mail::message>
    Dear {{$booking->user->name}},
    <p>We are delighted to confirm your reservation at {{env('APP_NAME')}}! 🌟 Your booking details are as follows:</p>
    <p><strong>Booking Details:</strong></p>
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
    <p>We look forward to hosting you! Should you need any further assistance before your arrival or if you have any questions about your stay, 
        please don't hesitate to reach out to us at [Hotel Contact Information]</p>.
   <p>Thank you for choosing {{env('APP_NAME')}}. We wish you a pleasant and comfortable stay! 😊</p>
    
   <p>You can view your booking details by clicking the button below</p>
<x-mail::button :url="route('dashboard')">
Dashboard
</x-mail::button>

Warm Regards,<br>
{{ config('app.name') }}
</x-mail::message>
