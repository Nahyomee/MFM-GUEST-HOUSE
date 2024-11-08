<x-mail::message>
Dear {{$user->name}},
<p>These are your login details for {{env('APP_NAME')}}:</p>
<ul>
    <li>Email: {{$user->email}}</li>
    <li>Password: <b>Password1!#</b></li>
</ul>

<p>
    For security reasons, we recommend changing your password after your first login. 
    If you encounter any issues logging in or have questions, 
    please feel free to reach out to our support team at [Support Email/Phone Number]
</p>

<p>
    Thank you for choosing {{env('APP_NAME')}}. We look forward to making your stay comfortable and memorable.
</p>
<x-mail::button :url="route('dashboard')">
Login
</x-mail::button>

Warm Regards,<br>
{{ config('app.name') }}
</x-mail::message>
