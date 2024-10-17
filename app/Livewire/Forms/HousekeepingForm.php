<?php

namespace App\Livewire\Forms;

use App\Models\Housekeeping;
use App\Models\Room;
use App\Models\Staff;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Validate;
use Livewire\Form;

class HousekeepingForm extends Form
{
    
    public ?Housekeeping $housekeeping = null;

    public $room = '';
    public $staff = '';
    public $task = '';
    public $description = '';

    public function store()
    {
        $validated = $this->validate([
            'room' => ['required','string', Rule::in(Room::all()->pluck('id'))],
            'staff' => ['required', Rule::in(Staff::all('id')->pluck('id'))],
            'task' => ['required','string'],
            'description' => ['required','string'],
        ]);

        $task = Housekeeping::create($validated + [
            'room_id' => $validated['room'],
            'staff_id' => $validated['staff'],
        ]);
        if($task){
            $this->reset();
            return true;
        }else{
            return false;
        }
    }

    public function update()
    {
        $validated = $this->validate([
            'room' => ['required','string', Rule::in(Room::all()->pluck('id'))],
            'staff' => ['required', Rule::in(Staff::all('id')->pluck('id'))],
            'task' => ['required','string'],
            'description' => ['required','string'],
        ]);

        $task = $this->housekeeping->update($validated + [
            'room_id' => $validated['room'],
            'staff_id' => $validated['staff'],
        ]);
        if($task){
            return true;
        }else{
            return false;
        }
    }

    public function setTask(Housekeeping $task)
    {
        $this->housekeeping = $task;
        $this->room = $task->room_id;
        $this->staff = $task->staff_id;
        $this->task = $task->task;
        $this->description = $task->description;
    }
}
