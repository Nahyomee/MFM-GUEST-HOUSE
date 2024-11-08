<div wire:ignore.self class="card w-100 overflow-hidden">
    <div class="card-header">My Rooms</div>
    <div class="card-body">
        <div class="row">

            @foreach ($myRooms as $mine)
                <div class="col-sm-3 col-xl-3">
                    <div class="card bg-primary-subtle shadow-none mb-2">
                        <div class="card-body p-4">
                        <div class="d-flex align-items-start">
                            @if ($mine->status == 'reserved')
                            <div class="ms-auto">
                                <div class="dropdown dropstart">
                                    <a href="javascript:void(0)" class="link text-dark" id="dropdownMenuButton" data-bs-toggle="dropdown" aria-expanded="false">
                                    <i class="ti ti-dots-vertical fs-7"></i>
                                    </a>
                                    <ul class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                                   
                                    @if($mine->status == 'reserved')
                                    <li>
                                        <a class="dropdown-item" href="javascript:void(0)"
                                        wire:click="$dispatch('edit-reservation', {id: {{$mine->id}}})">Edit Reservation</a>
                                    </li>
                                    <li>
                                        <a class="dropdown-item" href="javascript:void(0)"
                                        wire:click="$dispatch('cancel-reservation', {id: {{$mine->id}}})"
                                        wire:confirm='Are you sure you want to cancel? This action is irreversible'>
                                        Cancel Reservation</a>
                                    </li>
                                    <li>
                                        <a class="dropdown-item" href="javascript:void(0)"
                                        wire:click="$dispatch('pay', {id: {{$mine->id}}})">Pay</a>
                                    </li>
                                    @endif
                                    </ul>
                                </div>
                            </div>
                            @endif
                        </div>
                            @if($mine->status == 'booked')
                            <span class="badge bg-success-subtle text-success fw-bold">{{$mine->nights}} nights -
                                ({{ucwords($mine->booked_status)}})
                            </span>
                            @else
                            <span class="badge bg-warning-subtle text-warning fw-bold">{{$mine->nights}} nights -
                                ({{ucwords($mine->status)}})
                            </span>
                            @endif
                            
                            <div class="d-flex align-items-center mt-2">                           
                                <h5 class="mb-0 fw-semibold">{{$mine->room->name}}</h5>
                            </div>
                            <div class="d-flex align-items-center mt-2">
                                <h3 class="mb-0 fw-bolder fs-7">₦ {{number_format($mine->amount_paid / $mine->nights)}}</h3>
                                <span class="fw-bold">/ night</span>
                            </div>
                        </div>
                    </div>
                </div>
                
            @endforeach

        </div>
    </div>
</div>