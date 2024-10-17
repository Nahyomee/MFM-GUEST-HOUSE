<?php

namespace App\Livewire\Admin;

use App\Livewire\Forms\FrontDeskForm;
use App\Models\User;
use Livewire\Attributes\Layout;
use Livewire\Attributes\On;
use Livewire\Attributes\Title;
use Livewire\Component;

class FrontDesk extends Component
{
    #[Layout('components.layouts.admin')]
    #[Title('Front Desk Staff')]

    public FrontDeskForm $form;

    public ?User $user;


    public function addFrontDesk()
    {
        $this->authorize('createFrontDesk', User::class);
        if($this->form->store()){
            $this->dispatch('closeAddUserModal');
            $this->dispatch('refreshDatatable');
            
            flash()->success('Front Desk user created. 
                User should check their email to verify it.');

        }
        else{
           flash()->error('Error creating user.');
        }
    }

    public function deleteUser(User $user)
    {
        $this->authorize('deleteFrontDesk', $user);
        $user->removeRole('front desk');
        if($user->delete()){
                flash()->success('User deleted');
                $this->dispatch('refreshDatatable');
        }
        else{
            flash()->error('User not deleted');
        }
        
    }

    #[On('click-edit')]
    public function setEditModal($id)
    {
        $this->user = User::findOrFail($id);
        $this->form->setUser($this->user);
        $this->dispatch('openEditUserModal');
    }

    public function updateFrontDesk()
    {
        $this->authorize('updateFrontDesk', $this->user);
        if($this->form->update()){
            flash()->success('User updated.');
            $this->form->reset('name', 'email', 'phone', 'gender', 'country', 'password', 'password_confirmation');
            $this->dispatch('closeEditUserModal');
            $this->dispatch('refreshDatatable');
        }else{
           flash()->error('Error updating user.');
        }
        
    }
}
