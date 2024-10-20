<?php

namespace App\Livewire\Tables;

use Rappasoft\LaravelLivewireTables\DataTableComponent;
use Rappasoft\LaravelLivewireTables\Views\Column;
use App\Models\Review;
use Illuminate\Database\Eloquent\Builder;

class ReviewTable extends DataTableComponent
{
    protected $model = Review::class;

    public function configure(): void
    {
        $this->setPrimaryKey('id');
        $this->setPerPageAccepted([10, 25, 50, 100]);

    }
    
    public function builder(): Builder
    {
        return Review::query()->select(columns:[ 'reviews.id']);
    }
    public function columns(): array
    {
        return [
            Column::make("Room", "room.name")
                ->sortable(),
            Column::make("User", "user.name")
                ->sortable(),
            Column::make("Title", "title")
                ->sortable(),
            Column::make("Description", "description")
                ->sortable(),
            Column::make("Date", "created_at")
                ->sortable(),
            Column::make("")
                ->label(
                    function($row, Column $column) {
                            return '
                                <div class="dropdown dropstart">
                                <a href="javascript:void(0)" class="text-muted" id="dropdownMenuButton" data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="ti ti-dots-vertical fs-6"></i>
                                </a>
                                <ul class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                                
                                    <li>
                                    <a class="dropdown-item d-flex align-items-center gap-3" wire:click="$parent.deleteReview('.$row->id.')"
                                    wire:confirm="Are you sure you want to delete this review?">
                                    <i class="fs-4 ti ti-trash"></i>Delete
                                    </a>
                                </li>
                                    </ul>
                                </div>';
                    })
                ->html(),
        ];
    }
}
