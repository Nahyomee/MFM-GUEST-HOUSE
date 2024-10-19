<?php

namespace App\Livewire\Guest;

use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

class Rooms extends Component
{
    #[Layout('layouts.app')]
    #[Title('My Rooms')]
    
    public function render()
    {
        return view('livewire.guest.rooms');
    }
}
