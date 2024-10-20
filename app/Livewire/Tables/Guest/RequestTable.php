<?php

namespace App\Livewire\Tables\Guest;

use Rappasoft\LaravelLivewireTables\DataTableComponent;
use Rappasoft\LaravelLivewireTables\Views\Column;
use App\Models\Request;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Number;
use Rappasoft\LaravelLivewireTables\Views\Filters\SelectFilter;

class RequestTable extends DataTableComponent
{
    protected $model = Request::class;

    public $user;

    public function configure(): void
    {
        $this->setPrimaryKey('id');
        $this->setPerPageAccepted([10, 25, 50, 100]);

    }
    
    public function builder(): Builder{
        return Request::query()->select(columns:[ 'requests.id', 'requests.order_status'])->where('user_id', $this->user);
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
            Column::make("Service", "service.name")
                ->sortable(),
            Column::make("Description", "description")
                ->sortable(),
            Column::make("Amount paid", "amount_paid")
                ->format(
                    fn($val, $row, Column $col) => Number::currency($row->amount_paid, 'NGN')
                )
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
                        }
                    
                        return $status;
                    })
                ->html()
                ->sortable(),
            Column::make("Date Ordered", "created_at")
                ->sortable(),
        ];
    }
}
