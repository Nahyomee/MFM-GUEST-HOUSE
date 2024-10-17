<?php

namespace App\Livewire\Admin\Dashboard;

use Carbon\Carbon;
use Livewire\Component;

class OccupancyStatistics extends Component
{
    public $type = 'weekly';
    public $yAxis = [];
    public $xAxis = [];
    public function render()
    {
        return view('livewire.admin.dashboard.occupancy-statistics');
    }

    public function mount()
    {
        $start = Carbon::today()->startOfWeek()->toDateString();
        $end = Carbon::today()->startOfWeek()->toDateString();
        
    }

}
