<form wire:submit='search' class="hotel-booking-form-1-form flex-grow-1 d-flex align-items-end">
    <div class="form-group">
        <p class="hotel-booking-form-1-label text-lg-center">Check - in:</p>
        <input wire:model='check_in' class="" type="date">
        @error('check_in')
        <span class="text-danger" style="font-size: smaller">{{$message}}</span>
    @enderror  
    </div>
    <div class="form-group">        
        <p class="hotel-booking-form-1-label text-lg-center">Check - Out:</p>
        <input wire:model='check_out' class="" type="date" >   
        @error('check_out')
            <span class="text-danger" style="font-size: smaller">{{$message}}</span>
        @enderror                         
    </div>
    <div class="form-group">
        <p class="hotel-booking-form-1-label text-lg-center">Gender:</p>
        <select wire:model='gender'>
            <option value="">Choose gender</option>
            <option value="male">Male</option>
            <option value="female">Female</option>
        </select>
    </div>
    <div class="form-group">
        <p class="hotel-booking-form-1-label text-lg-center">No of guests:</p>
        <input wire:model='no_of_guests' type="number" class="form-control">
    </div>
    <div class="form-group">
        <button type="submit" class="btn-1">Check Availability<span></span></button>
    </div>
</form>