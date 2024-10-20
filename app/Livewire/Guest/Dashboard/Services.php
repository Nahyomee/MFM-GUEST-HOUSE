<?php

namespace App\Livewire\Guest\Dashboard;

use App\Models\Service;
use Livewire\Component;

class Services extends Component
{
    public function render()
    {
        $someServices = Service::limit(4)->get();

        return view('livewire.guest.dashboard.services', compact('someServices'));
    }
}
