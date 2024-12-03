<div>
    <div class="card-body bg-primary-subtle">
        <form wire:submit='loadRooms' class="row">
            <div class="col-sm-12 col-md-2">
            <div class="mb-3">
                <label class="form-label">Room Type</label>
                <select wire:model='room_type' class="form-select">
                <option value="">All</option>
                <option value="room">Rooms</option>
                <option value="hostel">Hostel</option>
                </select>
            </div>
            </div>
            <div class="col-sm-12 col-md-3">
            <div class="mb-3">
                <label class="form-label">Check in</label>
                <input type="date" min="{{date('Y-m-d')}}" wire:model='checkin' class="form-control" />
                @error('checkin')
                    <span class="text-danger">{{$message}}</span>
                @enderror
            </div>
            </div>
            <div class="col-sm-12 col-md-3">
            <div class="mb-3">
                <label class="form-label">Check Out</label>
                <input type="date" min="{{date('Y-m-d')}}" wire:model='checkout' class="form-control" />
                @error('checkin')
                    <span class="text-danger">{{$message}}</span>
                @enderror
            </div>
            </div>
            <div class="col-sm-12 col-md-2">
            <div class="mb-3">
                <label class="form-label">Gender</label>
                <select wire:model='gender' class="form-select">
                <option value="">All</option>
                <option value="male">Male</option>
                <option value="female">Female</option>
                </select>
            </div>
            </div>
            <div class="col-sm-12 col-md-2">
            <div class="mb-3">
                <label class="form-label">Guest</label>
                <input wire:model='guest' type="number" class="form-control" />
            </div>
            </div>
            <div class="text-end">
                <button type="submit" class="btn btn-primary">Check Availabity</button>
            </div>  
        </form> 
     </div>
     <div class="mt-2">

         <livewire:tables.admin.room-table theme="bootstrap-4" />
     </div>
     
</div>
