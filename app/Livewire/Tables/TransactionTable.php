<?php

namespace App\Livewire\Tables;

use Rappasoft\LaravelLivewireTables\DataTableComponent;
use Rappasoft\LaravelLivewireTables\Views\Column;
use App\Models\Transaction;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Number;
use Rappasoft\LaravelLivewireTables\Views\Filters\SelectFilter;

class TransactionTable extends DataTableComponent
{
    protected $model = Transaction::class;

    public function configure(): void
    {
        $this->setPrimaryKey('id');
        $this->setPerPageAccepted([10, 25, 50, 100]);
    }

    public function builder(): Builder
    {
        return Transaction::query()->select('transactions.id');
    }

    public function filters(): array
    {
        return [
            SelectFilter::make('Status')
            ->options([
                '' => 'All',
                'orders' => 'Orders',
                'booking' => 'Booking',
                'services' => 'Services',
            ])
            ->filter(function(Builder $builder, string $value) {
                if ($value === 'orders') {
                    $builder->where('type', 'orders');
                } elseif ($value === 'booking') {
                    $builder->where('type', 'booking');
                }elseif ($value === 'services') {
                    $builder->where('type', 'services');
                }
            })
        ];
    }

    public function columns(): array
    {
        return [
            Column::make("Transaction no", "transaction_no")
                ->sortable(),
            Column::make("Room", "room.name")
                ->sortable(),
            Column::make("User", "user.name")
                ->sortable(),
            Column::make("Type", "type")
                ->sortable(),
            Column::make("Description", "description")
                ->sortable(),
            Column::make("Amount", "amount")
                ->format(
                    fn($val, $row, Column $col) => Number::currency($row->amount, 'NGN')
                )
                ->sortable(),
            Column::make("Date", "created_at")
                ->format(
                    fn($val, $row, Column $col) => date('Y-m-d', strtotime($val))
                )
                ->sortable(),
        ];
    }
}
