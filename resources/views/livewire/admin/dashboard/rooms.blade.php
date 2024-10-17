<div wire:ignore.self class="card w-100 overflow-hidden">
    <div class="card-body">
        <div class="row">

            @foreach ($available_rooms as $available)
                <div class="col-sm-3 col-xl-3">
                    <div class="card bg-primary-subtle shadow-none mb-2">
                        <div class="card-body p-4">
                            @php
                                $discount = $available->type->activeDiscounts();
                            @endphp
                            @if($discount->count() > 0)
                            <span class="badge bg-success-subtle text-success">{{$discount->first()->percentage}}% Discount</span>
                            @endif
                            <div class="d-flex align-items-center mt-2">                           
                                <h5 class="mb-0 fw-semibold">{{$available->name}}</h5>
                            </div>
                            <div class="d-flex align-items-center mt-2">
                                <h3 class="mb-0 fw-bolder fs-7">₦ {{number_format($available->price)}}</h3>
                                <span class="fw-bold">/ night</span>
                            </div>
                        </div>
                    </div>
                </div>
                
            @endforeach

        </div>
    </div>
</div>