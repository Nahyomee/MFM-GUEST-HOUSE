<?php

namespace App\Livewire\Tables;

use App\Exports\FinancialRecordsExport;
use Rappasoft\LaravelLivewireTables\DataTableComponent;
use Rappasoft\LaravelLivewireTables\Views\Column;
use App\Models\Financials;
use Carbon\Carbon;
use Illuminate\Support\Number;
use Illuminate\Database\Eloquent\Builder;
use Livewire\Attributes\On;
use Maatwebsite\Excel\Facades\Excel;
use Rappasoft\LaravelLivewireTables\Views\Filters\DateRangeFilter;
use Rappasoft\LaravelLivewireTables\Views\Filters\SelectFilter;

class FinancialTable extends DataTableComponent
{
    protected $model = Financials::class;

    public $localRange;  
    public $rangedate; 


    public function mount($range, $daterange)
    {
        $this->localRange = $range;
        $this->rangedate = $daterange;
    }

    public function configure(): void
    {
        $this->setPrimaryKey('id');
        $this->setPerPageAccepted([10, 25, 50, 100]);
    }

    public function builder(): Builder
    {
        $records = $this->getRangeRecords();
        return $records->select('financials.id', 'financials.type')->orderByDesc('date');
    }

    public function filters(): array
    {
        return [
            SelectFilter::make('Status')
            ->options([
                '' => 'All',
                'income' => 'Income',
                'expense' => 'Expense',
            ])
            ->filter(function(Builder $builder, string $value) {
                if ($value === 'income') {
                    $builder->where('type', 'income');
                } elseif ($value === 'expense') {
                    $builder->where('type', 'expense');
                }
            }),
        ];
    }

    public function columns(): array
    {
        return [
            Column::make("Type")
                ->label(
                    function($row, Column $column) {
                        if($row->type == 'income'){
                            $type = '<span class="mb-1 badge rounded-pill  bg-success-subtle text-success">Income</span>';
                        }
                        elseif($row->type == 'expense'){
                            $type = '<span class="mb-1 badge rounded-pill  bg-danger-subtle text-danger">Expense</span>';
                        }else{

                            $type = '<span class="mb-1 badge rounded-pill  bg-warning-subtle text-warning">'.$row->type.'</span>';
                        }
                       
                        return $type;
                    })
                ->html()
                ->sortable(),
            Column::make("Category", "category")
                ->sortable(),
            Column::make("Description", "description")
                ->sortable(),
            Column::make("Amount", "amount")
                ->format(
                    fn($val, $row, Column $col) => Number::currency($row->amount, 'NGN')
                )
                ->sortable(),
            Column::make("Date", "date")
                ->sortable(),
        ];
    }

    public function bulkActions(): array
{
    return [
        'export' => 'Export',
    ];
}
 
public function export()
{
    $users = $this->getSelected();
 
    $this->clearSelected();
 
    return Excel::download(new FinancialRecordsExport($users), 'financial_records.xlsx');
}

    public function getRangeRecords ()
    {
        $finance = Financials::query();
        switch($this->localRange){
            case 'all':
                return $finance;
                
            case 'today':
                $today = date('Y-m-d');
                return $finance->where('date', $today);
              
            case 'week':
                $startWeek = Carbon::today()->startOfWeek()->toDateString();
                $endWeek = Carbon::today()->endOfWeek()->toDateString();
                return $finance->whereBetween('date', [$startWeek, $endWeek]);
              
            case 'month':
                $startMonth = Carbon::today()->startOfMonth()->toDateString();
                $endMonth = Carbon::today()->endOfMonth()->toDateString();
                return $finance->whereBetween('date', [$startMonth, $endMonth]);

            case 'year':
                $startYear = Carbon::today()->startOfYear()->toDateString();
                $endYear = Carbon::today()->endOfYear()->toDateString();
                return $finance->whereBetween('date', [$startYear, $endYear]);

            case 'custom':
                [$start, $end] = explode(' to ', $this->rangedate);
                return $finance->whereBetween('date', [$start, $end]);
            default:
                return $finance;
        }
    }

}
