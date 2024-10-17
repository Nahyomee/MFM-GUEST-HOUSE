<?php

namespace App\Livewire\Tables;

use Rappasoft\LaravelLivewireTables\DataTableComponent;
use Rappasoft\LaravelLivewireTables\Views\Column;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;

class FrontDeskTable extends DataTableComponent
{
    protected $model = User::class;

    public function configure(): void
    {
        $this->setPrimaryKey('id');
        $this->setPerPageAccepted([10, 25, 50, 100]);

    }

    public function builder(): Builder
    {
        return User::query()->select('users.id')->role('front desk');
    }

    public function columns(): array
    {
        return [
            Column::make("Name", "name")
                ->sortable(),
            Column::make("Email", "email")
                ->sortable(),
            Column::make("Gender", "gender")
                ->sortable(),
            Column::make("Phone", "phone")
                ->sortable(),
            Column::make("Country", "country")
                ->sortable(),
            Column::make("Date Added", "created_at")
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
                                    <a class="dropdown-item d-flex align-items-center gap-3" wire:click="$dispatch(\'click-edit\', {id: '.$row->id.'})">
                                    <i class="fs-4 ti ti-edit"></i>Edit
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item d-flex align-items-center gap-3" wire:click="$parent.deleteUser('.$row->id.')"
                                    wire:confirm="Are you sure you want to delete this user?">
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
