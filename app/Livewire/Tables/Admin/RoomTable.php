<?php

namespace App\Livewire\Tables\Admin;

use Rappasoft\LaravelLivewireTables\DataTableComponent;
use Rappasoft\LaravelLivewireTables\Views\Column;
use App\Models\Room;
use App\Models\RoomType;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Number;
use Livewire\Attributes\On;

class RoomTable extends DataTableComponent
{
    protected $model = Room::class;
    public $room_type = '';
    public $gender = '';

    public function configure(): void
    {
        $this->setPrimaryKey('id');
        $this->setPerPageAccepted([10, 25, 50, 100]);
    }

    public function builder(): Builder
    {
        $rooms =  Room::query();
        if($this->room_type){
            $type = RoomType::whereLike('name', '%hostel%')->pluck('id')->toArray();
            if($this->room_type == 'hostel'){
                $rooms = $rooms->whereIn('room_type_id', $type);
            }else{
                $rooms = $rooms->whereNotIn('room_type_id', $type);
            }
        }
        
        return $rooms->select(columns: 'rooms.id');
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
            Column::make("Capacity", "capacity")
                    ->sortable(),
            Column::make("Facility", "facility")
                ->collapseAlways(),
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
                                    <a class="dropdown-item d-flex align-items-center gap-3" wire:click="$dispatch(\'edit-room\', {id: '.$row->id.'})">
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


    #[On('loadrooms')]
    public function loadAllRooms($rooms)
    {
        $this->room_type = $rooms->room_type;
    }
}
