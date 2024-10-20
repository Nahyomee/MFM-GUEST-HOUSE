<?php

namespace App\Livewire\Guest;

use App\Livewire\Forms\Guest\ServiceForm;
use App\Models\Service;
use Livewire\Attributes\Layout;
use Livewire\Attributes\On;
use Livewire\Attributes\Title;
use Livewire\Component;

class Services extends Component
{
    #[Layout('layouts.app')]
    #[Title('Services')]

    public function render()
    {
        return view('livewire.guest.services');
    }

 

}
