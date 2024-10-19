<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use Livewire\Attributes\Layout;
use Livewire\Attributes\On;
use Livewire\Attributes\Title;

class Transactions extends Component
{
    #[Layout('components.layouts.admin')]
    #[Title(content: 'Transactions')]
    public function render()
    {
        return view('livewire.admin.transactions');
    }
}
