<x-mail::message>
    Dear {{$booking->user->name}}
    <p>We regret to inform you that your reservation at {{env('APP_NAME')}} has been successfully cancelled as per your request.</p>
    
    <p><strong> Cancelled Reservation Details:</strong></p>
    <ul>
        <li>Reservation Number: {{$booking->reservationNumber}}</li>
        <li>OriginalGuest Name: {{$booking->user->name}}</li>
        <li>Original Check-in Date: {{$booking->check_in}}</li>
        <li>Original Check-out Date: {{$booking->check_out}}</li>
        <li>Room: {{$booking->room->name}}</li>

    </ul>
    <p>We're sorry to see you go, but we understand that plans can change. 
        Should you need to book with us again in the future, 
        we would be more than happy to assist you and welcome you back to {{env('APP_NAME')}}.</p>
    <p>If this cancellation was made in error or if you have any questions regarding our cancellation policy, 
        please feel free to contact us at [Hotel Contact Information]. <br>
        We hope to host you on a future stay!</p>

 Warm Regards,<br>
{{ config('app.name') }}
</x-mail::message>
