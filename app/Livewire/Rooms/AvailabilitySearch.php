<?php

namespace App\Livewire\Rooms;

use Illuminate\Http\Request;
use Livewire\Component;

class AvailabilitySearch extends Component
{
    public $check_in;
    public $check_out;
    public $gender;
    public $no_of_guests;
    public function render()
    {
        return view('livewire.rooms.availability-search');
    }

    public function mount(Request $request)
    {
        $this->check_in = $request->check_in;
        $this->check_out = $request->check_out;
        $this->gender = $request->gender;
        $this->no_of_guests = $request->no_of_guests;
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
