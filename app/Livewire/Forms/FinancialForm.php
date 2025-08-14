<?php

namespace App\Livewire\Forms;

use App\Models\Financials;
use Livewire\Attributes\Validate;
use Livewire\Form;

class FinancialForm extends Form
{
    public ?Financials $finance = null;
    public $type = '';
    public $category = '';
    public $amount = '';
    public $description = '';
    public $date = '';


    public function store()
    {
        $validated = $this->validate([
            'type' => ['required', 'string', 'in:income,expense'],
            'amount' => ['required', 'numeric', 'min:100'],
            'category' => ['required', 'string'],
            'description' => ['required', 'string'],
            'date' => ['required', 'date', 'before:tomorrow'],
        ]);

        
        $finance = Financials::create($validated);
        if($finance){
            $this->reset();
            return true;
        }
        return false;
    }
}
