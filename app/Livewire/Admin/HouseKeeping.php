<?php

namespace App\Livewire\Admin;

use App\Livewire\Forms\HousekeepingForm;
use App\Models\Housekeeping as ModelsHousekeeping;
use App\Models\Room;
use App\Models\Staff;
use Livewire\Attributes\Layout;
use Livewire\Attributes\On;
use Livewire\Attributes\Title;
use Livewire\Component;

class HouseKeeping extends Component
{

    #[Layout('components.layouts.admin')]
    #[Title('Housekeeping')]

    public HousekeepingForm $form;

    public ?ModelsHousekeeping $task;

    public function render()
    {
        $staff = Staff::all();
        $rooms = Room::all();
        return view('livewire.admin.house-keeping', compact('rooms','staff'));
    }

    public function addTask()
    {
        $this->authorize('create', ModelsHousekeeping::class);
        if($this->form->store()){
            $this->dispatch('closeAddTaskModal');
            $this->dispatch('refreshDatatable');
            
            flash()->success('Task created.');

        }
        else{
           flash()->error('Error creating task.');
        }
    }

    
    #[On(event: 'edit-task')]
    public function setEditModal($id)
    {
        $this->task = ModelsHousekeeping::findOrFail($id);
        $this->form->setTask($this->task);
        $this->dispatch('openEditTaskModal');
    }

    #[On(event: 'mark-complete')]
    public function markComplete($id)
    {
        $task = ModelsHousekeeping::findOrFail($id);
        $this->authorize('update', $task);
        $task->status = 'done';
        if($task->save()){
            flash()->success('Task completed.');
            $this->dispatch('refreshDatatable');


        }else {
            flash()->error('Error in carrying out request.');
        }
    }

    public function updateTask()
    {
        $this->authorize('update', $this->task);
        if($this->form->update()){
            flash()->success('Task updated.');
            $this->form->reset( );
            $this->dispatch('closeEditTaskModal');
            $this->dispatch('refreshDatatable');
        }else{
           flash()->error('Error updating Task.');
        }
        
    }

    public function deleteTask(ModelsHousekeeping $task)
    {

        $this->authorize('delete', $task);
        if($task->delete()){
                flash()->success('Task deleted');
                $this->dispatch('refreshDatatable');
        }
        else{
            flash()->error('Task not deleted');
        }  
        
    } 

}
