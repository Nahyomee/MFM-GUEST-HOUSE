<?php

namespace App\Livewire\Index;

use Closure;
use Livewire\Component;

class AvailabilitySearch extends Component
{
    public $check_in;
    public $check_out;
    public $gender;
    public $no_of_guests;
    public function render()
    {
        return view('livewire.index.availability-search');
    }

    public function search()
    {
        $this->validate([
            'check_in' => ['nullable', 'required_with:check_out', 'date','after_or_equal:today'],
            'check_out' => ['nullable','required_with:check_in', 'date','after_or_equal:check_in'],
            'gender' => ['nullable', 'string', 'in:female,male' ],
            'no_of_guests' => ['nullable', 'integer'],
        ]);

        $filter = array_filter($this->all());
        return redirect()->route('rooms', http_build_query($filter));
    }
}
