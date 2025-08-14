<?php

namespace App\Livewire\Admin;

use App\Livewire\Forms\FinancialForm;
use App\Livewire\Tables\FinancialTable;
use App\Models\Financials;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Reactive;
use Livewire\Attributes\Title;
use Livewire\Component;

class Finance extends Component
{
    
    #[Layout('components.layouts.admin')]
    #[Title('Financial Records')]

    public $range = 'all';
    public $daterange = null;

    public FinancialForm $form;

    protected $listeners = [
        'rangeChanged' => 'updateRange',
        'dateRangeUpdated' => 'updateRangeWithCustom',
    ];

    public function render()
    {
        return view('livewire.admin.finance');
    }

    public function addRecord()
    {
        $this->authorize('create', Financials::class);
        if($this->form->store()){
            $this->dispatch('closeAddRecordModal');
            $this->dispatch('refreshDatatable');
            $this->dispatch('record-change');
            
            flash()->success('Record created.');

        }
        else{
           flash()->error('Error creating record.');
        }
    }

    public function updateRange($value)
    {
        $this->range = $value;
    }

    public function updateRangeWithCustom($dateRange)
    {
        $this->range = 'custom';
        $this->daterange = $dateRange; 
    }
}
