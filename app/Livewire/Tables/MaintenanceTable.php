<?php

namespace App\Livewire\Tables;

use Rappasoft\LaravelLivewireTables\DataTableComponent;
use Rappasoft\LaravelLivewireTables\Views\Column;
use App\Models\Maintenance;
use Illuminate\Database\Eloquent\Builder;

class MaintenanceTable extends DataTableComponent
{
    protected $model = Maintenance::class;

    public function configure(): void
    {
        $this->setPrimaryKey('id');
        $this->setPerPageAccepted([10,25,50,100]);
    }

    public function builder(): Builder
    {
        return Maintenance::query()->select(columns: ['maintenances.id']);

    }

    public function columns(): array
    {
        return [
            Column::make("Type", "type")
                ->sortable(),
            Column::make("Person", "person")
                ->sortable(),
            Column::make("Activity", "activity")
                ->sortable(),
            Column::make("Date", "date")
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
                                    <a class="dropdown-item d-flex align-items-center gap-3" wire:click="$dispatch(\'edit-maintenance\', {id: '.$row->id.'})">
                                    <i class="fs-4 ti ti-edit"></i>Edit
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item d-flex align-items-center gap-3" wire:click="$parent.deletemaintenance('.$row->id.')"
                                    wire:confirm="Are you sure you want to delete this item?">
                                    <i class="fs-4 ti ti-trash"></i>Delete
                                    </a>
                                </li>
                                </ul>
                            </div>';
                       
                        return $actions;
                    })
                ->html(),
          /*   Column::make("Date" )
                ->label(
                    function( $row, Column $column) {
                       
                        return date('d M, Y', strtotime($row->check_in) ).
                        ' - '.date('d M, Y', strtotime($row->check_out) );
                    })
                ->sortable()
                ->html(), */
        ];
    }
}
