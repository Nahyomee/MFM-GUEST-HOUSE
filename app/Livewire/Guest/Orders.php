<?php

namespace App\Livewire\Guest;

use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

class Orders extends Component
{
    #[Layout('layouts.app')]
    #[Title('Orders')]

    public function render()
    {
        return view('livewire.guest.orders');
    }
}
