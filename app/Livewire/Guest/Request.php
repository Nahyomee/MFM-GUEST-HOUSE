<?php

namespace App\Livewire\Guest;

use Livewire\Component;

use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;

class Request extends Component
{
    #[Layout('layouts.app')]
    #[Title('Requests')]
    public function render()
    {
        return view('livewire.guest.request');
    }
    
}
