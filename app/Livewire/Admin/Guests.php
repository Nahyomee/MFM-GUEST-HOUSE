<?php

namespace App\Livewire\Admin;

use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

class Guests extends Component
{
    #[Layout('components.layouts.admin')]
    #[Title('Guests')]

    public function render()
    {
        return view('livewire.admin.guests');
    }
}
