<?php

namespace App\Livewire\Admin\Dashboard;

use App\Models\Financials;
use Carbon\Carbon;
use Livewire\Attributes\On;
use Livewire\Component;

class FinancialStatistics extends Component
{
    public $range;
    public $localRange ;
    public $rangedate;
    
    public $income = 0;
    public $expense = 0;

    public function mount($range, $daterange)
    {
        $this->localRange = $range;
        $this->rangedate = $daterange;
    }

    public function render()
    {
        //dd($this->range); 
        $this->getRangeRecords();
        return view('livewire.admin.dashboard.financial-statistics');
    }

  
    public function getRangeRecords ()
    {
        switch($this->localRange){
            case 'all':
                $this->income = Financials::income()->sum('amount');
                $this->expense = Financials::expense()->sum('amount');
                break;
            case 'today':
                $today = date('Y-m-d');
                $this->income = Financials::income()->where('date', $today)->sum('amount');
                $this->expense = Financials::expense()->where('date', $today)->sum('amount');
                break;
            case 'week':
                $startWeek = Carbon::today()->startOfWeek()->toDateString();
                $endWeek = Carbon::today()->endOfWeek()->toDateString();
                $this->income = Financials::income()->whereBetween('date', [$startWeek, $endWeek])->sum('amount');
                $this->expense = Financials::expense()->whereBetween('date', [$startWeek, $endWeek])->sum('amount');
                break;
            case 'month':
                $startMonth = Carbon::today()->startOfMonth()->toDateString();
                $endMonth = Carbon::today()->endOfMonth()->toDateString();
                $this->income = Financials::income()->whereBetween('date', [$startMonth, $endMonth])->sum('amount');
                $this->expense = Financials::expense()->whereBetween('date', [$startMonth, $endMonth])->sum('amount');
                break;
            case 'year':
                $startYear = Carbon::today()->startOfYear()->toDateString();
                $endYear = Carbon::today()->endOfYear()->toDateString();
                $this->income = Financials::income()->whereBetween('date', [$startYear, $endYear])->sum('amount');
                $this->expense = Financials::expense()->whereBetween('date', [$startYear, $endYear])->sum('amount');
                break;
            case 'custom':
                [$start, $end] = explode(' to ', $this->rangedate);
                $this->income = Financials::income()->whereBetween('date', [$start, $end])->sum('amount');
                $this->expense = Financials::expense()->whereBetween('date', [$start, $end])->sum('amount');
        
                break;
            default:
                $this->income = Financials::income()->sum('amount');
                $this->expense = Financials::expense()->sum('amount');
                break;
        }
    }
   

}
