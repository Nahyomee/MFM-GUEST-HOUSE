<?php

namespace App\Livewire\Tables;

use Rappasoft\LaravelLivewireTables\DataTableComponent;
use Rappasoft\LaravelLivewireTables\Views\Column;
use App\Models\Booking;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Number;

class ReservedTable extends DataTableComponent
{
    protected $model = Booking::class;

    public $status;

    public function configure(): void
    {
        $this->setPrimaryKey('id');
        $this->setPerPageAccepted([10, 25, 50, 100]);
    }

    public function builder(): Builder
    {
        if($this->status == "latest"){
            return Booking::query()->select(columns: 
            ['bookings.id', 'bookings.check_in', 'bookings.check_out', 'bookings.id_no', 'bookings.booked_status'])
                ->where('bookings.status', 'reserved'
                )->orderByDesc('bookings.created_at');
        }else{
            return Booking::query()->select(columns: 
                ['bookings.id', 'bookings.check_in', 'bookings.check_out', 'bookings.id_no', 'bookings.booked_status'])
                    ->where('bookings.status', 'reserved');

        }

    }

    public function columns(): array
    {
        return [
            Column::make("Reservation ID", )
            ->label(
                function($row, Column $column) {
                   
                    return $row->reservationNumber;
                })
            ->sortable(),
            Column::make("User", "user.name")
                ->sortable(),
            Column::make("Room", "room.name")
                ->sortable(),
            Column::make("Id type", "id_type")
                ->collapseAlways(),
            Column::make("Id no", "id_no")
                ->label( function($row, Column $columm){
                    return Crypt::decrypt($row->id_no);
                })
                ->collapseAlways(),
            Column::make("Check in & Check Out" )
                ->label(
                    function( $row, Column $column) {
                       
                        return date('d M, Y', strtotime($row->check_in) ).
                        ' - '.date('d M, Y', strtotime($row->check_out) );
                    })
                ->sortable()
                ->html(),
            Column::make("No of guests", "no_of_guests")
                ->sortable(),
            Column::make("Discount", "discount")
                ->sortable()
                ->collapseAlways(),
            Column::make("Amount paid", "amount_paid")
                ->format(
                    fn($val, $row, Column $col) =>'₦'.Number::format($row->amount_paid, 2)
                )
                ->sortable(),
            Column::make("Status", "booked_status")
                ->label(
                    function($row, Column $column) {
                        if($row->booked_status == 'checked-in'){
                            $status = '<span class="mb-1 badge rounded-pill  bg-success-subtle text-dark">Checked In</span>';
                        }elseif($row->booked_status == 'pending'){
                            $status = '<span class="mb-1 badge rounded-pill  bg-warning-subtle text-warning">Pending</span>';
                        }
                        elseif($row->booked_status == 'cancelled'){
                            $status = '<span class="mb-1 badge rounded-pill  bg-primary-subtle text-danger">Cancelled</span>';
                        }
                        elseif($row->booking_status == 'checked-out'){
                            $status = '<span class="mb-1 badge rounded-pill  bg-primary-subtle text-danger">Checked Out</span>';
                           
                        }
                    
                        return $status;
                    })
                ->html()
                ->sortable(),
            Column::make("")
                ->label(
                    function($row, Column $column) {
                        $actions = '';
                        if($row->booked_status != 'cancelled'){
                            $actions = '
                                <div class="dropdown dropstart">
                                <a href="javascript:void(0)" class="text-muted" id="dropdownMenuButton" data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="ti ti-dots-vertical fs-6"></i>
                                </a>
                                <ul class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                                 
                                <li>
                                    <a class="dropdown-item d-flex align-items-center gap-3" wire:click="$dispatch(\'edit-reservation\', {id: '.$row->id.'})">
                                    <i class="fs-4 ti ti-edit"></i>Edit
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item d-flex align-items-center gap-3" wire:click="$dispatch(\'pay\', {id: '.$row->id.'})">
                                    <i class="fs-4 ti ti-credit-card"></i>Pay
                                    </a>
                                </li>
                                
                                    <li>
                                    <a class="dropdown-item d-flex align-items-center gap-3" wire:click="$dispatch(\'cancel-reservation\', {id: '.$row->id.'})"
                                    wire:confirm="Are you sure you want to cancel this reservation?">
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
