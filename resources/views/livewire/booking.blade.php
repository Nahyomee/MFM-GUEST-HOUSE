<div class="col-lg-8 m-auto">
    <h5 class="fw-bold text-center">{{ucwords($type)}} for {{$room->name}} | Dates: {{$check_in}} - {{$check_out}}</h5>
    <h5 class="text-center">Total Amount: ₦{{number_format($amount_paid,2)}}</h5>
    <div class="p-5 with-shadow">
        <form wire:submit='save' >
            <h5 class="mb-5">Guest Info</h5>
            <div class="row">
                <div class="form-group col-md-12">
                    <label for="">Name</label>
                    <input type="text" wire:model="name" placeholder="John Doe">
                    @error('name')
                        <span class="text-danger fs-6">{{$message}}</span>
                    @enderror  
                </div>
                
                <div class="form-group col-md-12">
                    <label for="">Email</label>
                    <input type="email"  wire:model='email' placeholder="johndoe@mail.com">
                    @error('email')
                        <span class="text-danger fs-6">{{$message}}</span>
                    @enderror 
                </div>
                <div class="form-group col-md-12">
                    <label for="">Phone</label>
                    <input type="tel" wire:model="phone" placeholder="0800000000">
                    @error('tel')
                        <span class="text-danger fs-6">{{$message}}</span>
                    @enderror 
                </div>
                <div class="form-group col-md-12">
                    <label for="">Date of Birth</label>
                    <input type="date" wire:model="dob" placeholder="Date of Birth">
                    @error('dob')
                        <span class="text-danger fs-6">{{$message}}</span>
                    @enderror 
                </div>
                <div class="form-group">
                    <label for="">ID</label>
                    <select wire:model='id_type'>
                        <option value="">Choose ID</option>
                        <option value="passport">Passport</option>
                        <option value="national id">National ID</option>
                        <option value="driving license">Driving License</option>
                        <option value="voters card">Voters Card</option>
                    </select>
                    @error('id_type')
                        <span class="text-danger fs-6">{{$message}}</span>
                    @enderror 
                </div>
                <div class="form-group col-md-12">
                    <label for="">ID Number</label>
                    <input type="text" wire:model="id_no"  placeholder="ID number">
                    @error('id_no')
                    <span class="text-danger fs-6">{{$message}}</span>
                @enderror 
                </div>
                <div class="form-group">
                    <label for="">Country</label>
                    <select wire:model='country'>
                        @foreach (config('countries') as $countries)
                            <option value="{{$countries}}">{{$countries}}</option>
                        @endforeach
                    </select>
                    @error('country')
                    <span class="text-danger fs-6">{{$message}}</span>
                @enderror 
                </div>
               
                <div class="form-group col-md-12">
                    <button class="btn-1" type="submit"  wire:loading.remove wire:target='save' >Submit Now <i class="fa fa-right-arrow-1"></i><span></span></button>
                    <button style="display: none" type="button" class="btn-1" disabled wire:loading wire:target='save'>Booking... <span> <i
                        class="fa-solid fa-spinner fa-spin-pulse"></i></span></button>
                </div>
            </div>
        </form>
    </div>
</div>