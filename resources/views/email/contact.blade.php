<x-mail::message>
    <p>Good day, a message from {{$contact['name']}} has been sent</p>
    <p>Details of contact are as follows:
        <ul>
            <li> <b>Subject:</b> {{$contact['subject']}}</li>
            <li> <b>Name:</b> {{$contact['name']}}</li>
            <li> <b>Email:</b> {{$contact['email']}}</li>
        </ul>
    </p>
    <x-mail::panel>
    
        <b>Message:</b><br> <em>{{$contact['inquiry']}}</em>
    </x-mail::panel>

Thanks,<br>
{{ config('app.name') }}
</x-mail::message>
