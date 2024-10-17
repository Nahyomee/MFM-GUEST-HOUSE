<?php

namespace App\Livewire\Tables;

use Rappasoft\LaravelLivewireTables\DataTableComponent;
use Rappasoft\LaravelLivewireTables\Views\Column;
use App\Models\Discount;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Rappasoft\LaravelLivewireTables\Views\Filters\SelectFilter;

class DiscountTable extends DataTableComponent
{
    protected $model = Discount::class;

    public function configure(): void
    {
        $this->setPrimaryKey('id');
        $this->setPerPageAccepted([10,25,50,100]);
    }

    public function builder(): Builder
    {
        return Discount::query()->select(columns: 'discounts.id');
    }

    public function filters(): array
   {
       return [
           SelectFilter::make('Status')
           ->options([
               '' => 'All',
               'active' => 'Active',
               'inactive' => 'Inactive',
           ])
           ->filter(function(Builder $builder, string $value) {
                $today = Carbon::today()->toDateString();
               if ($value === 'active') {
                   $builder->whereDate('start_date', '<=', $today)
                        ->whereDate('end_date', '>=', $today);
               } elseif ($value === 'inactive') {
                   $builder->whereDate('start_date', '>', $today)
                            ->orWhereDate('end_date', '<', $today);
               }
           }),
       ];
    }

    public function columns(): array
    {
        return [
            Column::make("Discount name", "name")
            ->sortable(),
            Column::make("Percentage(%)", "percentage")
            ->sortable(),
            Column::make("Room type", "type.name")
                ->sortable(),
            Column::make("Start date", "start_date")
                ->sortable(),
            Column::make("End date", "end_date")
                ->sortable(),
            Column::make("Status", "status")
                ->label(
                    function($row, Column $column) {
                        if($row->status == 'active'){
                            $status = '<span class="mb-1 badge rounded-pill  bg-success-subtle text-dark">Active</span>';
                        }
                        else{
                            $status = '<span class="mb-1 badge rounded-pill  bg-primary-subtle text-danger">Inactive</span>';
                           
                        }
                    
                        return $status;
                    })
                ->html()
                ->sortable(),
            Column::make("")
                ->label(
                    function($row, Column $column) {
                        $actions = '
                                <div class="dropdown dropstart">
                                <a href="javascript:void(0)" class="text-muted" id="dropdownMenuButton" data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="ti ti-dots-vertical fs-6"></i>
                                </a>
                                <ul class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                                <li>
                                    <a class="dropdown-item d-flex align-items-center gap-3" wire:click="$dispatch(\'edit-discount\', {id: '.$row->id.'})">
                                    <i class="fs-4 ti ti-edit"></i>Edit
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item d-flex align-items-center gap-3" wire:click="$parent.deleteDiscount('.$row->id.')"
                                    wire:confirm="Are you sure you want to delete this discount?">
                                    <i class="fs-4 ti ti-trash"></i>Delete
                                    </a>
                                </li>
                                </ul>
                            </div>';
                       
                        return $actions;
                    })
                ->html(),
        ];
    }
}
