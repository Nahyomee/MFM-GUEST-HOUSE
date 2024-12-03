<?php

namespace App\Livewire\Admin;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class Notification extends Component
{
    public ?User $user;
    public function render()
    {
        $this->user = User::find(Auth::user()->id);
        $notifications = $this->user->unreadNotifications;
        return view('livewire.admin.notification', compact('notifications'));
    }

    public function markAsRead($id)
    {
        //dd($id);
    }

    public function markAllAsRead()
    {
        $this->user->unreadNotifications->markAsRead();
    }
}
