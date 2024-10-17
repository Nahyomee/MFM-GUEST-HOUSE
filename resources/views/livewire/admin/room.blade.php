<div class="body-wrapper">
    <div class="container-fluid">

    <div class="position-relative overflow-hidden">
        <div class="py-3">
          <div class="row align-items-center">
            <div class="col-9">
              <h4 class="fw-semibold mb-8">Rooms</h4>
              <nav aria-label="breadcrumb" class="mb-3">
                <ol class="breadcrumb bg-primary-subtle px-3 py-2 rounded">
                  <li class="breadcrumb-item">
                    <a href="{{route('admin.dashboard')}}" wire:navigate class="text-primary d-flex align-items-center">
                      Dashboard
                    </a>
                  </li>
                  <li class="breadcrumb-item active text-dark " aria-current="page">
                    Room Settings
                  </li>
                </ol>
              </nav>
            </div>
          </div>
        </div>
      </div>

    <div class="card ">
      <div class="card-body datatables">
          <div class="d-flex align-items-center justify-content-between mb-4">     
            <div class="mt-4 mt-md-0">
                <ul class="nav nav-tabs" role="tablist">
                <li class="nav-item">
                    <a class="nav-link rounded active" data-bs-toggle="tab" href="#Rooms" role="tab">
                    <span>Rooms</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link rounded" data-bs-toggle="tab" href="#Hostel" role="tab">
                    <span>Hostel</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link rounded" data-bs-toggle="tab" href="#Discount" role="tab">
                    <span>Discount</span>
                    </a>
                </li>
                </ul>
            </div>    
          </div>
          <div class="tab-content mt-3">
            <livewire:admin.rooms.room>

            <livewire:admin.rooms.hostel>
            
            <livewire:admin.rooms.discount>
           
           
          </div>
      </div>
    </div>
  </div>


  <div wire:ignore.self class="modal fade" id="addroom" tabindex="-1" aria-labelledby="addroom">
    <div class="modal-dialog" role="document">
      <div class="modal-content">
        <div class="modal-header d-flex align-items-center">
          <h4 class="modal-title" id="exampleModalLabel1">
              {{$modalTitle}}
          </h4>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <form wire:submit='addRoom' class="mt-3 form-horizontal">
            <div class="mb-3">
                <label for="formFileMultiple" class="form-label">Choose Image(s)</label>
                <input wire:model='form.images' class="form-control  @error('form.images') is-invalid @enderror" type="file" id="formFileMultiple" multiple accept="image/png, image/jpeg, image/webp" >
                @error('form.images')
                <div class="invalid-feedback">{{$message}}</div>
                @enderror
                @error('form.images.*')
                <div class="invalid-feedback">{{$message}}</div>
                @enderror
            </div>
            <div class="mb-3">
                <label for="email" class="form-label">Room Type</label>
                <select {{$type == 'hostel' ? 'disabled' : '' }} wire:model="form.room_type" class="form-control @error('form.room_type') is-invalid @enderror" type="text" name="room_type">
                    <option value="">Choose Room Type</option>
                    @foreach ($types as $room_type)
                         <option value="{{$room_type->id}}">{{$room_type->name}}</option>
                     @endforeach
                 </select>
                 @error('form.room_type')
                 <div class="invalid-feedback">{{$message}}</div>
                 @enderror
            </div>
            @if($type == 'hostel')
            <div class="mb-3">
                <label for="phone" class="form-label">Gender</label>
                <select wire:model="form.gender" id="gender" class="form-control @error('form.gender') is-invalid @enderror"" type="text" name="gender">
                    <option value="">Choose</option>
                    <option value="female">Female</option>
                    <option value="male">Male</option>
                </select>
                @error('form.gender')
                <div class="invalid-feedback">{{$message}}</div>
                @enderror
            </div>
            @endif
            <div class="mb-3">
              <label class="form-label">Name</label>
              <input type="text" class="form-control @error('form.name') is-invalid @enderror" wire:model="form.name" autofocus>
              @error('form.name')
              <div class="invalid-feedback">{{$message}}</div>
              @enderror
            </div>
            <div class="mb-3">
                <label class="form-label">Room No</label>
                <input type="text" class="form-control @error('form.room_no') is-invalid @enderror" wire:model="form.room_no" autofocus>
                @error('form.room_no')
                <div class="invalid-feedback">{{$message}}</div>
                @enderror
              </div>
            <div class="mb-3">
              <label for="price" class="form-label">Price (per night)</label>
              <input type="number" wire:model="form.price" class="form-control @error('form.price') is-invalid @enderror"/>
              @error('form.price')
              <div class="invalid-feedback">{{$message}}</div>
              @enderror
            </div>
            <div class="mb-3">
                <label for="capacity" class="form-label">Capacity</label>
                <input type="number" wire:model="form.capacity" class="form-control @error('form.capacity') is-invalid @enderror"/>
                @error('form.capacity')
                <div class="invalid-feedback">{{$message}}</div>
                @enderror
            </div>
            <div class="mb-3">
                <label class="form-label">Facilities</label>
                <textarea class="form-control p-7 @error('form.facility') is-invalid @enderror" wire:model='form.facility' cols="20" rows="1" placeholder="Facilities"></textarea>

                @error('form.facility')
                <div class="invalid-feedback">{{$message}}</div>
                @enderror
            </div>
            <div class="mb-3">
                <label class="form-label">Description</label>
                <textarea class="form-control p-7 @error('form.description') is-invalid @enderror" wire:model='form.description' cols="20" rows="1" placeholder="Description"></textarea>

                @error('form.description')
                <div class="invalid-feedback">{{$message}}</div>
                @enderror
            </div>

            <div class="modal-footer">
                <button type="submit" class="btn btn-primary" wire:loading.remove>
                  Add
                </button>
                <button type="button" class="btn btn-primary" disabled wire:loading>Saving <span><i class="fa-solid fa-spinner fa-spin-pulse"></i></span></button>
                <button type="reset" class="btn bg-warning-subtle text-danger">
                  Reset
                </button>
                <button type="button" class="btn bg-danger-subtle text-danger " data-bs-dismiss="modal">
                    Close
                  </button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>

  <div wire:ignore.self class="modal fade" id="editroom" tabindex="-1" aria-labelledby="editroom">
    <div class="modal-dialog" role="document">
      <div class="modal-content">
        <div class="modal-header d-flex align-items-center">
          <h4 class="modal-title" id="exampleModalLabel1">
              {{$modalTitle}}
          </h4>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <form wire:submit='updateRoom' class="mt-3 form-horizontal">
            {{$errors}}
            <div class="mb-3">
                <label for="formFileMultiple" class="form-label">Choose Image(s)</label>
                <input wire:model='form.images' class="form-control  @error('form.images') is-invalid @enderror" type="file" id="formFileMultiple" multiple accept="image/png, image/jpeg, image/webp" >
                @error('form.images')
                <div class="invalid-feedback">{{$message}}</div>
                @enderror
                @error('form.images.*')
                <div class="invalid-feedback">{{$message}}</div>
                @enderror
            </div>
            <div class="mb-3">
                <label for="email" class="form-label">Room Type</label>
                <select {{$type == 'hostel' ? 'disabled' : '' }} wire:model="form.room_type" class="form-control @error('form.room_type') is-invalid @enderror" type="text" name="room_type">
                    <option value="">Choose Room Type</option>
                    @foreach ($types as $room_type)
                         <option value="{{$room_type->id}}">{{$room_type->name}}</option>
                     @endforeach
                 </select>
                 @error('form.room_type')
                 <div class="invalid-feedback">{{$message}}</div>
                 @enderror
            </div>
            @if($type == 'hostel')
            <div class="mb-3">
                <label for="phone" class="form-label">Gender</label>
                <select wire:model="form.gender" id="gender" class="form-control @error('form.gender') is-invalid @enderror"" type="text" name="gender">
                    <option value="">Choose</option>
                    <option value="female">Female</option>
                    <option value="male">Male</option>
                </select>
                @error('form.gender')
                <div class="invalid-feedback">{{$message}}</div>
                @enderror
            </div>
            @endif
            <div class="mb-3">
              <label class="form-label">Name</label>
              <input type="text" class="form-control @error('form.name') is-invalid @enderror" wire:model="form.name" autofocus>
              @error('form.name')
              <div class="invalid-feedback">{{$message}}</div>
              @enderror
            </div>
            <div class="mb-3">
                <label class="form-label">Room No</label>
                <input type="text" class="form-control @error('form.room_no') is-invalid @enderror" wire:model="form.room_no" autofocus>
                @error('form.room_no')
                <div class="invalid-feedback">{{$message}}</div>
                @enderror
              </div>
            <div class="mb-3">
              <label for="price" class="form-label">Price (per night)</label>
              <input type="number" wire:model="form.price" class="form-control @error('form.price') is-invalid @enderror"/>
              @error('form.price')
              <div class="invalid-feedback">{{$message}}</div>
              @enderror
            </div>
            <div class="mb-3">
                <label for="capacity" class="form-label">Capacity</label>
                <input type="number" wire:model="form.capacity" class="form-control @error('form.capacity') is-invalid @enderror"/>
                @error('form.capacity')
                <div class="invalid-feedback">{{$message}}</div>
                @enderror
            </div>
            <div class="mb-3">
                <label class="form-label">Facilities</label>
                <textarea class="form-control p-7 @error('form.facility') is-invalid @enderror" wire:model='form.facility' cols="20" rows="1" placeholder="Facilities"></textarea>

                @error('form.facility')
                <div class="invalid-feedback">{{$message}}</div>
                @enderror
            </div>
            <div class="mb-3">
                <label class="form-label">Description</label>
                <textarea class="form-control p-7 @error('form.description') is-invalid @enderror" wire:model='form.description' cols="20" rows="1" placeholder="Description"></textarea>

                @error('form.description')
                <div class="invalid-feedback">{{$message}}</div>
                @enderror
            </div>

            <div class="modal-footer">
                <button type="submit" class="btn btn-primary" wire:loading.remove>
                  Update
                </button>
                <button type="button" class="btn btn-primary" disabled wire:loading>Saving <span><i class="fa-solid fa-spinner fa-spin-pulse"></i></span></button>
                <button type="reset" class="btn bg-warning-subtle text-danger">
                  Reset
                </button>
                <button type="button" class="btn bg-danger-subtle text-danger " data-bs-dismiss="modal">
                    Close
                  </button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>

   
</div>
    <script>
        window.addEventListener('openEditRoomModal', event => {
          $("#editroom").modal('show');
        })
    
        window.addEventListener('closeEditRoomModal', event => {
          $("#editroom").modal('hide');
        })
    
        window.addEventListener('closeAddRoomModal', event => {
          $("#addroom").modal('hide');
        })
        window.addEventListener('openAddRoomModal', event => {
          $("#addroom").modal('show');
        })
    </script>
  