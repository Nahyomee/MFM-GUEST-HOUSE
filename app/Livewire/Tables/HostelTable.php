<?php

namespace App\Livewire\Tables;

use Rappasoft\LaravelLivewireTables\DataTableComponent;
use Rappasoft\LaravelLivewireTables\Views\Column;
use App\Models\Room;
use App\Models\RoomType;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Number;
use Rappasoft\LaravelLivewireTables\Views\Filters\SelectFilter;

class HostelTable extends DataTableComponent
{
    protected $model = Room::class;

    public function configure(): void
    {
        $this->setPrimaryKey('id');
        $this->setPerPageAccepted([10, 25, 50, 100]);
    }

    public function builder(): Builder
    {
        $type = RoomType::whereIn('name', ['hostel', 'Hostel'])->first();
        return Room::query()->select(columns: 'rooms.id')->where('room_type_id', $type->id);

    }

    public function filters(): array
   {
       return [
           SelectFilter::make('Gender')
           ->options([
               '' => 'All',
               'male' => 'Male',
               'female' => 'Female',
           ])
           ->filter(function(Builder $builder, string $value) {
               if ($value === 'male') {
                   $builder->where('gender', "male");
               } elseif ($value === 'female') {
                   $builder->where('gender', "female");
               }
           }),
       ];
    }

    public function columns(): array
    {
        return [
            Column::make("Room type", "type.name")
                ->sortable(),
            Column::make("Name", "name")
                ->sortable(),
            Column::make("Room no", "room_no")
                ->format(
                    fn($val, $row, Column $col) => ucwords($row->room_no)
                )
                ->sortable(),
            Column::make("Price", "price")
                ->format(
                    fn($val, $row, Column $col) => Number::currency($row->price, 'NGN')
                )
                ->sortable(),
            Column::make("Gender", "gender")
                ->sortable(),
            Column::make("Capacity", "capacity")
                    ->sortable(),
            Column::make("Facility", "facility")
                ->sortable(),
            Column::make("Description", "description")
                ->collapseAlways(),
            Column::make("Status", "status")
                ->format(
                    function($val, $row, Column $column) {
                        if($row->status == 'reserved'){
                            $status = '<span class="mb-1 badge rounded-pill  bg-primary-subtle text-danger">'.ucwords($row->status).'</span>';
                        }
                        elseif($row->status == 'booked'){
                            $status = '<span class="mb-1 badge rounded-pill  bg-warning-subtle text-warning">'.ucwords($row->status).'</span>';
                        }
                        else{
                            $status = '<span class="mb-1 badge rounded-pill  bg-success-subtle text-dark">'.ucwords($row->status).'</span>';
                        }
                       
                        return $status;
                    })
                ->html(),
                Column::make("Images")
                ->collapseAlways()
                ->label(
                    function($row, Column $column) {
                        $img = '';
                        $images = Room::find($row->id)->images;
                        foreach($images as $image)
                        {
                            $img .= '<img src='.asset('storage/rooms/'.$image->image).' width="50px" class="me-1">';
                        }
                        return $img;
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
                                    <a class="dropdown-item d-flex align-items-center gap-3" wire:click="$dispatch(\'edit-hostel\', {id: '.$row->id.'})">
                                    <i class="fs-4 ti ti-edit"></i>Edit
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item d-flex align-items-center gap-3" wire:click="$parent.deleteRoom('.$row->id.')"
                                    wire:confirm="Are you sure you want to delete this room?">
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
