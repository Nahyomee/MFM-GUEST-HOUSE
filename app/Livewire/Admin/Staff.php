<?php

namespace App\Livewire\Admin;

use App\Livewire\Forms\StaffForm;
use App\Models\Staff as ModelsStaff;
use Livewire\Attributes\Layout;
use Livewire\Attributes\On;
use Livewire\Attributes\Title;
use Livewire\Component;

class Staff extends Component
{
    #[Layout('components.layouts.admin')]
    #[Title('Staff')]

    public StaffForm $form;
    public ?ModelsStaff $staff;


    public function addStaff()
    {
        $this->authorize('create', Staff::class);
        if($this->form->store()){
            flash()->success('Staff created.');
            $this->dispatch('closeAddStaffModal');
            $this->dispatch('refreshDatatable');
        }else{
           flash()->error('Error creating staff.');
        }
        
    }

    public function updateStaff()
    {
        $this->authorize('update', $this->staff);
        if($this->form->update()){
            flash()->success('Staff updated.');
            $this->form->reset('name', 'role', 'phone', 'address');
            $this->dispatch('closeEditStaffModal');
            $this->dispatch('refreshDatatable');
        }else{
           flash()->error('Error updating staff.');
        }
        
    }

     public function deleteStaff(ModelsStaff $staff)
    {
        $this->authorize('delete', $staff);
        if($staff->delete()){
            flash()->success('Staff deleted');
            $this->dispatch('refreshDatatable');

        }
        else flash()->error('Error deleting staff');

    }

    #[On('edit-staff')]
    public function setEditModal($id)
    {
        $this->staff = ModelsStaff::findOrFail($id);
        $this->form->setStaff($this->staff);
        $this->dispatch('openEditStaffModal');
    }
}
