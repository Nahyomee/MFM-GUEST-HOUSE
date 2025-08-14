<?php

namespace App\Livewire\Forms;

use App\Livewire\Admin\Maintenance;
use App\Models\Maintenance as ModelsMaintenance;
use Livewire\Attributes\Validate;
use Livewire\Form;

class MaintenanceForm extends Form
{
    public ?ModelsMaintenance $maintenance = null;

    public $type = '';
    public $person = '';
    public $activity = '';
    public $date = '';

    public function store()
    {
        $validated = $this->validate([
            'type' => ['required','string'],
            'person' => ['required'],
            'activity' => ['required','string'],
            'date' => ['required','date'],
        ]);

        $maintenance = ModelsMaintenance::create($validated);
        if($maintenance){
            $this->reset();
            return true;
        }else{
            return false;
        }
    }

    public function update()
    {
        $validated = $this->validate([
            'type' => ['required','string'],
            'person' => ['required'],
            'activity' => ['required','string'],
            'date' => ['required','date'],
        ]);

        $maintenance = $this->maintenance->update($validated);
        if($maintenance){
            return true;
        }else{
            return false;
        }
    }

    public function setMaintenance(ModelsMaintenance $maintenance)
    {
        $this->maintenance = $maintenance;
        $this->type = $maintenance->type;
        $this->activity = $maintenance->activity;
        $this->person = $maintenance->person;
        $this->date = $maintenance->date;
    }
}
