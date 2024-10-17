<?php

namespace App\Livewire\Tables;

use Rappasoft\LaravelLivewireTables\DataTableComponent;
use Rappasoft\LaravelLivewireTables\Views\Column;
use App\Models\MartItem;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Number;
use Rappasoft\LaravelLivewireTables\Views\Filters\SelectFilter;

class MartTable extends DataTableComponent
{
    protected $model = MartItem::class;

    public function configure(): void
    {
        $this->setPrimaryKey('id');
        $this->setPerPageAccepted([10, 25, 50, 100]);

    }

    public function builder(): Builder{
        return MartItem::query()->select(columns: 'mart_items.id');
   }

   public function filters(): array
   {
       return [
           SelectFilter::make('Status')
           ->options([
               '' => 'All',
               'out of stock' => 'Out of Stock',
               'low stock' => 'Low Stock',
               'in stock' => 'In Stock',
           ])
           ->filter(function(Builder $builder, string $value) {
               if ($value === 'out of stock') {
                   $builder->where('quantity', 0);
               } elseif ($value === 'low stock') {
                   $builder->whereBetween('quantity', [1,10]);
               }elseif ($value === 'in stock') {
                $builder->where('quantity', '>', 10);
            }
           }),
       ];
   }

    public function columns(): array
    {
        return [
            Column::make("Image")
                ->format(
                    fn($value, $row, Column $col) => '<img src="'.asset('storage/items/'.$row->image).'" width="50px">'
                )->html(),
            Column::make("Name", "name")
                ->sortable(),
            Column::make("Price", "price")
                ->format(
                    fn($val, $row, Column $col) => Number::currency($row->price, 'NGN')
                )
                ->sortable(),
            Column::make("Quantity", "quantity")
                ->sortable(),
            Column::make("Description", "description")
                ->collapseAlways(),
            Column::make("Status")
                ->label(
                    function($row, Column $column) {
                        if($row->quantity == 0){
                            $status = '<span class="mb-1 badge rounded-pill  bg-danger-subtle text-danger">Out of stock</span>';
                        }
                        elseif($row->quantity > 0 && $row->quantity <= 10){
                            $status = '<span class="mb-1 badge rounded-pill  bg-warning-subtle text-warning">Low stock</span>';
                        }
                        else{
                            $status = '<span class="mb-1 badge rounded-pill  bg-success-subtle text-success">In-stock</span>';
                        }
                       
                        return $status;
                    })
                ->html(),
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
                                    <a class="dropdown-item d-flex align-items-center gap-3" wire:click="$dispatch(\'edit-mart\', {id: '.$row->id.'})">
                                    <i class="fs-4 ti ti-edit"></i>Edit
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item d-flex align-items-center gap-3" wire:click="$parent.deleteItem('.$row->id.')"
                                    wire:confirm="Are you sure you want to delete this item?">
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
