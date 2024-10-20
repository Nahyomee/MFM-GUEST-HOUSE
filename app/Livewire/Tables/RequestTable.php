<?php

namespace App\Livewire\Tables;

use Rappasoft\LaravelLivewireTables\DataTableComponent;
use Rappasoft\LaravelLivewireTables\Views\Column;
use App\Models\Request;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Number;
use Rappasoft\LaravelLivewireTables\Views\Filters\SelectFilter;

class RequestTable extends DataTableComponent
{
    protected $model = Request::class;

    public function configure(): void
    {
        $this->setPrimaryKey('id');
        $this->setPerPageAccepted([10, 25, 50, 100]);

    }

    public function builder(): Builder
    {
        return Request::query()->select(columns:[ 'requests.id', 'requests.order_status']);
    }

    public function filters(): array
    {
        return [
            SelectFilter::make('Status')
            ->options([
                '' => 'All',
                'pending' => 'Pending',
                'in progress' => 'In Progress',
                'completed' => 'Completed',
            ])
            ->filter(function(Builder $builder, string $value) {
                if ($value === 'pending') {
                    $builder->where('order_status', 'pending');
                } elseif ($value === 'in progress') {
                    $builder->where('order_status', 'in progress');
                }elseif ($value === 'completed') {
                    $builder->where('order_status', 'completed');
                }
            }),
        ];
    }

    public function columns(): array
    {
        return [
            Column::make("Room", "room.name")
            ->sortable(),
            Column::make("User", "user.name")
            ->sortable(),
            Column::make("service", "service.name")
                ->sortable(),
            Column::make("Description", "description")
                ->sortable(),
            Column::make("Amount paid", "amount_paid")
                ->format(
                    fn($val, $row, Column $col) => Number::currency($row->amount_paid, 'NGN')
                )
                ->sortable(),
                
            Column::make("Date", "created_at")
                ->sortable(),
            Column::make("Status", "order_status")
                ->label(
                    function($row, Column $column) {
                        if($row->order_status == 'pending'){
                            $status = '<span class="mb-1 badge rounded-pill  bg-danger-subtle text-danger">Pending</span>';
                        }
                        elseif($row->order_status == 'in progress'){
                            $status = '<span class="mb-1 badge rounded-pill  bg-warning-subtle text-warning">In Progress</span>';
                        }
                        elseif($row->order_status == 'completed'){
                            $status = '<span class="mb-1 badge rounded-pill  bg-success-subtle text-success">Completed</span>';
                        }else{
                            $status = '<span class="mb-1 badge rounded-pill  bg-danger-subtle text-danger">'.ucwords($row->order_status).'</span>';

                        }
                    
                        return $status;
                    })
                ->html()
                ->sortable(),
            Column::make("")
                ->label(
                    function($row, Column $column) {
                        $actions = '';
                        if($row->order_status == "pending"){
                            $actions = '
                                <div class="dropdown dropstart">
                                <a href="javascript:void(0)" class="text-muted" id="dropdownMenuButton" data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="ti ti-dots-vertical fs-6"></i>
                                </a>
                                <ul class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                                <li>
                                    <a class="dropdown-item d-flex align-items-center gap-3" wire:click="$parent.inProgress('.$row->id.')"
                                    wire:confirm="Are you sure you want to change this order to in progress?">
                                    <i class="fs-4 ti ti-dots"></i>Change to <b>in progress</b></p>
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item d-flex align-items-center gap-3" wire:click="$parent.cancel('.$row->id.')"
                                    wire:confirm="Are you sure you want to cancel this order?">
                                    <i class="fs-4 ti ti-circle-x"></i>Cancel
                                    </a>
                                </li>
                                </ul>
                            </div>';
                        }elseif($row->order_status == "in progress"){
                            $actions = '
                                <div class="dropdown dropstart">
                                <a href="javascript:void(0)" class="text-muted" id="dropdownMenuButton" data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="ti ti-dots-vertical fs-6"></i>
                                </a>
                                <ul class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                                <li>
                                    <a class="dropdown-item d-flex align-items-center gap-3" wire:click="$parent.complete('.$row->id.')"
                                    wire:confirm="Are you sure you want to change this order to completed?">
                                    <i class="fs-4 ti ti-check"></i>Change to <b>completed</b></p>
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item d-flex align-items-center gap-3" wire:click="$parent.cancel('.$row->id.')"
                                    wire:confirm="Are you sure you want to cancel this order?">
                                    <i class="fs-4 ti ti-circle-x"></i>Cancel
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
