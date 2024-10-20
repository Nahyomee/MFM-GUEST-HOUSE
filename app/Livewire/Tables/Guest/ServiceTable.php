<?php

namespace App\Livewire\Tables\Guest;

use Rappasoft\LaravelLivewireTables\DataTableComponent;
use Rappasoft\LaravelLivewireTables\Views\Column;
use App\Models\Service;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Number;

class ServiceTable extends DataTableComponent
{
    protected $model = Service::class;

    public $user;

    public function configure(): void
    {
        $this->setPrimaryKey('id');
        $this->setPerPageAccepted([10,25,50,100]);
    }

    public function builder(): Builder
    {
        return Service::query()->select('services.id');
    }

    public function columns(): array
    {
        return [
            Column::make("Name", "name")
                ->sortable(),
            Column::make("Price", "price")
                ->format(
                    fn($val, $row, Column $col) => Number::currency($row->price, 'NGN')
                )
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
                                    <a class="dropdown-item d-flex align-items-center gap-3" wire:click="$dispatch(\'request-service\', {id: '.$row->id.'})">
                                    <i class="fs-4 ti ti-send"></i>Request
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
