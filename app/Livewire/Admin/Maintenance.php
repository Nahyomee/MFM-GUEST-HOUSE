<?php

namespace App\Livewire\Admin;

use App\Livewire\Forms\MaintenanceForm;
use App\Models\Maintenance as ModelsMaintenance;
use Livewire\Attributes\Layout;
use Livewire\Attributes\On;
use Livewire\Attributes\Title;
use Livewire\Component;

class Maintenance extends Component
{

    #[Layout('components.layouts.admin')]
    #[Title('Maintenance')]

    public MaintenanceForm $form;

    public ?ModelsMaintenance $maintenance;
   
    public function addMaintenance()
    {
        $this->authorize('create', ModelsMaintenance::class);
        if($this->form->store()){
            $this->dispatch('closeAddMaintenanceModal');
            $this->dispatch('refreshDatatable');
            
            flash()->success('Maintenance created.');

        }
        else{
           flash()->error('Error creating maintenance.');
        }
    }

    
    #[On(event: 'edit-maintenance')]
    public function setEditModal($id)
    {
        $this->maintenance = ModelsMaintenance::findOrFail($id);
        $this->form->setMaintenance($this->maintenance);
        $this->dispatch('openEditMaintenanceModal');
    }

    public function updateMaintenance()
    {
        $this->authorize('update', $this->maintenance);
        if($this->form->update()){
            flash()->success('Maintenance updated.');
            $this->form->reset( );
            $this->dispatch('closeEditMaintenanceModal');
            $this->dispatch('refreshDatatable');
        }else{
           flash()->error('Error updating Maintenance.');
        }
        
    }

    public function deleteMaintenance(ModelsMaintenance $maintenance)
    {

        $this->authorize('delete', $maintenance);
        if($maintenance->delete()){
                flash()->success('Maintenance deleted');
                $this->dispatch('refreshDatatable');
        }
        else{
            flash()->error('Maintenance not deleted');
        }  
        
    } 
}
