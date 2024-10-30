<?php

namespace App\Livewire;

use App\Mail\ContactMail;
use App\Rules\Recaptcha;
use Illuminate\Support\Facades\Mail;
use Livewire\Component;

class Contact extends Component
{
    public $name; 

    public $email; 

    public $subject;

    public $inquiry;

    public $recaptcha;
    public function render()
    {
        return view('livewire.contact');
    }

    public function send()
    {
        $validated = $this->validate([
            'name' => ['required','string','max:100'],
            'email' => ['required','email'],
            'subject' => ['required','string','max:100'],
            'inquiry' => ['required','string','max:1000'],
            'recaptcha' => ['required', new Recaptcha()]
        ]);

        Mail::to(env('MAIL_FROM_ADDRESS'))->send(new ContactMail($validated));

        toastr()->success('Message has been sent successfully');
        $this->reset();
    }
}
