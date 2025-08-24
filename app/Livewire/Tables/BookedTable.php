<?php

namespace App\Livewire\Tables;

use Rappasoft\LaravelLivewireTables\DataTableComponent;
use Rappasoft\LaravelLivewireTables\Views\Column;
use App\Models\Booking;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Number;
use Rappasoft\LaravelLivewireTables\Views\Filters\SelectFilter;

class BookedTable extends DataTableComponent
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
        if($this->status == "checked_in"){
            return Booking::query()->select(columns: 
            ['bookings.id', 'bookings.check_in', 'bookings.check_out', 'bookings.booked_status', 'bookings.id_no'])
                ->where('bookings.status', 'booked')
                ->whereIn('bookings.booked_status', ['checked-in', 'checked-out'])->orderBy('bookings.check_in');
        }else{
            return Booking::query()->select(columns: 
            ['bookings.id', 'bookings.check_in', 'bookings.check_out', 'bookings.booked_status', 'bookings.id_no'])
                ->where('bookings.status', 'booked')->orderBy('bookings.check_in');

        }

    }

    public function filters(): array
    {
        $filters = [];
        if($this->status == 'checked_in'){
            $filters[] = SelectFilter::make('Status')
            ->options([
                '' => 'All',
                'checked in' => 'Checked In',
                'checked out' => 'Checked Out',
            ])
            ->filter(function(Builder $builder, string $value) {
                if ($value === 'checked in') {
                    $builder->where('booked_status', 'checked-in');
                } elseif ($value === 'checked out') {
                    $builder->where('booked_status', 'checked-out');
                }
             });
        }
        return $filters;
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
                ->sortable()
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
            Column::make("Payment method", "payment_method")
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
                        $status = '';
                        if($row->booked_status == 'checked-in'){
                            //check if the check out date has reached
                            $status = '<span class="mb-1 badge rounded-pill  bg-success-subtle text-dark">Checked In</span>';
                            if(Carbon::today()->toDateString() >= Carbon::parse($row->check_out)->toDateString()){
                                $status = '<span class="mb-1 badge rounded-pill  bg-danger-subtle text-danger">Due Out</span>';
                            }
                        }elseif($row->booked_status == 'pending'){
                            $status = '<span class="mb-1 badge rounded-pill  bg-warning-subtle text-warning">Pending</span>';
                        }
                        elseif($row->booked_status == 'cancelled'){
                            $status = '<span class="mb-1 badge rounded-pill  bg-primary-subtle text-danger">Cancelled</span>';
                        }
                        elseif($row->booked_status == 'checked-out'){
                            $status = '<span class="mb-1 badge rounded-pill  bg-primary-subtle text-danger">Checked Out</span>';
                           
                        }
                    
                        return $status;
                    })
                ->html()
                ->sortable(),
                //checkd in bookings will have option of check out, pending will have cancel or checkin (only if the date is between the checkin and checkout)
                //checked out and cancelled will have nothing
                Column::make("")
                ->label(
                    function($row, Column $column) {
                        $actions = '';
                        if($row->booked_status == 'checked-in'){
                            $actions = '
                                <div class="dropdown dropstart">
                                <a href="javascript:void(0)" class="text-muted" id="dropdownMenuButton" data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="ti ti-dots-vertical fs-6"></i>
                                </a>
                                <ul class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                                 
                                    <li>
                                        <a class="dropdown-item d-flex align-items-center gap-3" wire:click="$dispatch(\'checkout\', {id: '.$row->id.'})"
                                        wire:confirm="Are you sure you want to checkout? This action is irreversible.">
                                        <i class="fs-4 ti ti-square-arrow-right"></i>Checkout
                                        </a>
                                    </li>
                                </ul>
                                </div>';
                        }
                        elseif($row->booked_status == 'pending'){
                            $actions = '
                                <div class="dropdown dropstart">
                                <a href="javascript:void(0)" class="text-muted" id="dropdownMenuButton" data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="ti ti-dots-vertical fs-6"></i>
                                </a>
                                <ul class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                                <li>
                                    <a class="dropdown-item d-flex align-items-center gap-3" wire:click="$dispatch(\'check-in\', {id: '.$row->id.'})"
                                    wire:confirm="Are you sure you want to check in?">
                                    <i class="fs-4 ti ti-square-arrow-left"></i>Check-in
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
