<div class="widget mb_40 gray-bg p_40" wire:ignore.self>
    <h4 class="mb_20">Your Reservation</h4>
    <div class="booking-form-3">
        <form wire:submit='savebooking' class="hotel-booking-form-1-form d-block">
            <div class="form-group mb_50">
                <p class="hotel-booking-form-1-label">Check - in:</p>
                <input type="date" wire:model.blur='check_in' min="{{date('Y-m-d')}}">
                @error('check_in')
                <span style="color: red;">{{$message}}</span>
            @enderror 
            </div>
            <div class="form-group">        
                <p class="hotel-booking-form-1-label">Check - Out:</p>
                <input min="{{date('Y-m-d')}}" wire:model.blur='check_out' type="date">    
                @error('check_out')
                    <span style="color: red;">{{$message}}</span>
                @enderror                        
            </div>
            <div class="form-group">
                <p class="hotel-booking-form-1-label">Gender:</p>
                <select wire:model='gender' class="select">
                    <option value="female">Female</option>                                        
                    <option value="male">Male</option>
                </select>
                @error('gender')
                    <span style="color: red;">{{$message}}</span>
                @enderror 
            </div>
            <div class="form-group mb_50">
                <p class="hotel-booking-form-1-label">No of Guests</p>
                <input type="number" wire:model.blur='no_of_guests' min="1">
                @error('no_of_guests')
                    <span style="color: red;">{{$message}}</span>
                @enderror 
            </div>
            <div class="form-group mt-2">
                <div class="d-flex align-items-center justify-content-between">
                    <p>Price</p>
                    <p>₦{{number_format($room->price, 2)}} per night</p>
                </div>
            </div>
            <div class="form-group mt-2">
                <div class="d-flex align-items-center justify-content-between">
                    <p>Duration</p>
                    <p>{{$duration}} night(s)</p>
                </div>
            </div>
            <div class="form-group mt-2">
                <div class="d-flex align-items-center justify-content-between">
                    <p>Discount</p>
                    <p>{{$discount}}%</p>
                </div>
            </div>
            <div class="form-group mt-4">                                    
                <div class="d-flex align-items-center justify-content-between">
                    <h4 class="mb_20">Total:</h4>
                    <p>₦{{number_format($amount_paid, 2)}}</p>
                </div>
            </div>
            <div class="form-group mb-0 d-flex align-items-center justify-content-between">
                <button style="width: 45%" type="submit" wire:click='setBooking' class="btn-1 btn-small">Book Now<span></span></button>
                
                <button style="width: 45%" type="submit" wire:click='setReservation' class="btn-1 btn-small">Reserve Now<span></span></button>

            </div>
        </form>
    </div>
</div>