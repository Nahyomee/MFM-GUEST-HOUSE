<?php

namespace App\Livewire\Guest;

use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

class Transactions extends Component
{
    #[Layout('layouts.app')]
    #[Title('Transactions')]
    public function render()
    {
        return view('livewire.guest.transactions');
    }
}
