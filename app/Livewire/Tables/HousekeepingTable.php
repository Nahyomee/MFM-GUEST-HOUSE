<?php

namespace App\Livewire\Tables;

use Rappasoft\LaravelLivewireTables\DataTableComponent;
use Rappasoft\LaravelLivewireTables\Views\Column;
use App\Models\Housekeeping;
use Illuminate\Database\Eloquent\Builder;
use Rappasoft\LaravelLivewireTables\Views\Filters\SelectFilter;

class HousekeepingTable extends DataTableComponent
{
    protected $model = Housekeeping::class;

    public function configure(): void
    {
        $this->setPrimaryKey('id');
        $this->setPerPageAccepted([10,25,50,100]);
    }

    public function builder(): Builder
    {
        return Housekeeping::query()->select(columns: ['housekeepings.id', 'housekeepings.status']);

    }

    public function filters(): array
   {
       return [
           SelectFilter::make(name: 'Status')
           ->options([
               '' => 'All',
               'done' => 'Done',
               'not done' => 'Not done',
           ])
           ->filter(function(Builder $builder, string $value) {
               if ($value === 'done') {
                   $builder->where('housekeepings.status', "done");
               } elseif ($value === 'not done') {
                   $builder->where('housekeepings.status', "not done");
               }
           }),
       ];
    }

    public function columns(): array
    {
        return [
            Column::make("Id", "id")
                ->sortable(),
            Column::make("Room ", "room.name")
                ->sortable(),
            Column::make("Room No", "room.room_no")
                ->sortable(),
            Column::make("Task", "task")
                ->sortable(),
            Column::make("Description", "description")
                ->sortable(),
            Column::make("Assigned to", "staff.name")
                ->sortable(),
            Column::make("Status", "status")
                ->label(
                function($row, Column $column) {
                    $status = '';
                    if($row->status == "done"){
                        $status = '<span class="mb-1 badge rounded-pill  bg-success-subtle text-success">Done</span>';
                    }
                    elseif($row->status == 'not done'){
                        $status = '<span class="mb-1 badge rounded-pill  bg-warning-subtle text-warning">Not done</span>';
                    }
                    return $status;
                })
                ->sortable()
                ->html(),
            Column::make("")
                ->label(
                    function($row, Column $column) {
                        $actions = '';
                        if($row->status == 'not done'){
                            $actions = '
                                <div class="dropdown dropstart">
                                <a href="javascript:void(0)" class="text-muted" id="dropdownMenuButton" data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="ti ti-dots-vertical fs-6"></i>
                                </a>
                                <ul class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                                <li>
                                    <a class="dropdown-item d-flex align-items-center gap-3" wire:click="$dispatch(\'edit-task\', {id: '.$row->id.'})">
                                    <i class="fs-4 ti ti-edit"></i>Edit
                                    </a>
                                </li>
                                <li>
                                <a class="dropdown-item d-flex align-items-center gap-3" wire:click="$dispatch(\'mark-complete\', {id: '.$row->id.'})">
                                <i class="fs-4 ti ti-check"></i>Mark as completed
                                </a>
                            </li>
                                <li>
                                    <a class="dropdown-item d-flex align-items-center gap-3" wire:click="$parent.deleteTask('.$row->id.')"
                                    wire:confirm="Are you sure you want to delete this item?">
                                    <i class="fs-4 ti ti-trash"></i>Delete
                                    </a>
                                </li>
                                </ul>
                            </div>';
                        }
                       
                        return $actions;
                    })
                ->html(),
        ];
    }
}
