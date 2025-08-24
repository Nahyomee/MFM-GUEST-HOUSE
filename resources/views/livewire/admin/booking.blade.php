<div>
    <div wire:ignore.self class="modal fade" id="book" tabindex="-1" aria-labelledby="bookModal">
        <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header d-flex align-items-center">
            <h4 class="modal-title" id="bookModal">
                {{$title}} - Guest Info
            </h4>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
            <form wire:submit='book' class="mt-3 form-horizontal">
                <div class="mb-3">
                    <label class="form-label">Name</label>
                    <input type="text" class="form-control @error('form.name') is-invalid @enderror" wire:model="form.name" autofocus>
                    @error('form.name')
                    <div class="invalid-feedback">{{$message}}</div>
                    @enderror
                </div>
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
                <div class="mb-3">
                    <label class="form-label">Date of Birth</label>
                    <input type="date" class="form-control @error('form.dob') is-invalid @enderror" wire:model="form.dob" autofocus>
                    @error('form.dob')
                    <div class="invalid-feedback">{{$message}}</div>
                    @enderror
                </div>
                <div class="mb-3">
                <label for="ID type" class="form-label ">ID type:</label>
                <select class="form-select fw-semibold form-control @error('form.id_type') is-invalid @enderror" wire:model='form.id_type'>
                        <option value="">Choose ID</option>
                        <option value="passport">Passport</option>
                        <option value="national id">National ID</option>
                        <option value="driving license">Driving License</option>
                        <option value="voters card">Voters Card</option>
                </select>
                @error('form.id_type')
                <div class="invalid-feedback">{{$message}}</div>
                @enderror
                </div>
                <div class="mb-3">
                    <label class="form-label">ID number</label>
                    <input type="text" class="form-control @error('form.id_no') is-invalid @enderror" wire:model="form.id_no" autofocus>
                    @error('form.id_no')
                    <div class="invalid-feedback">{{$message}}</div>
                    @enderror
                </div>
                <div class="mb-3">
                <label for="ID type" class="form-label">Country:</label>
                <select wire:model="form.country" class="form-control @error('form.country') is-invalid @enderror" type="text" >
                    @foreach (config('countries') as $countries)
                        <option value="{{$countries}}">{{$countries}}</option>
                    @endforeach
                </select>
                @error('form.country')
                <div class="invalid-feedback">{{$message}}</div>
                @enderror
                </div>
                <div class="mb-3">
                    <label class="form-label">Phone</label>
                    <input type="tel" class="form-control @error('form.phone') is-invalid @enderror" wire:model="form.phone" autofocus>
                    @error('form.phone')
                    <div class="invalid-feedback">{{$message}}</div>
                    @enderror
                </div>
                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" class="form-control @error('form.email') is-invalid @enderror" wire:model="form.email" autofocus>
                    @error('form.email')
                    <div class="invalid-feedback">{{$message}}</div>
                    @enderror
                </div>

                <h3>Booking details</h3>
                <div class="mb-3">
                <label for="Room No" class="form-label">Room</label>
                <select class="form-control fw-semibold @error('form.room') is-invalid @enderror" wire:model.blur='form.room'>
                    <option value="">Choose Room</option>
                    @foreach ($rooms as $bookroom)
                        <option value="{{$bookroom->id}}">{{$bookroom->name}}</option>
                    @endforeach
                </select>
                @error('form.room')
                    <div class="invalid-feedback">{{$message}}</div>
                @enderror
                </div>
                <div class="mb-3">
                    <label class="form-label">Check In</label>
                    <input type="date" class="form-control @error('form.check_in') is-invalid @enderror" wire:model.blur="form.check_in" autofocus>
                    @error('form.check_in')
                    <div class="invalid-feedback">{{$message}}</div>
                    @enderror
                </div>
                <div class="mb-3">
                    <label class="form-label">Check Out {{$days}}</label>
                    <input type="date" class="form-control @error('form.check_out') is-invalid @enderror" wire:model.blur="form.check_out" autofocus>
                    @error('form.check_out')
                    <div class="invalid-feedback">{{$message}}</div>
                    @enderror
                </div>
                <div class="mb-3">
                    <label class="form-label">No of Guests</label>
                    <input type="number" min="1" class="form-control @error('form.no_of_guests') is-invalid @enderror" wire:model.blur="form.no_of_guests" autofocus>
                    @error('form.no_of_guests')
                    <div class="invalid-feedback">{{$message}}</div>
                    @enderror
                </div>
                <div class="mb-3">
                    <label class="form-label">Discount(%)</label>
                    <input readonly type="number" class="form-control @error('form.discount') is-invalid @enderror" wire:model="form.discount" autofocus>
                    @error('form.discount')
                    <div class="invalid-feedback">{{$message}}</div>
                    @enderror
                </div>
                <div class="mb-3">
                    <label class="form-label">Amount to pay</label>
                    <input type="number" class="form-control @error('form.amount_paid') is-invalid @enderror" wire:model="form.amount_paid" autofocus>
                    @error('form.amount_paid')
                    <div class="invalid-feedback">{{$message}}</div>
                    @enderror
                </div>
                <div class="form-group">
                  <label for="">Payment Method</label>
                  <select class="form-control @error('form.payment_method') is-invalid @enderror" wire:model='form.payment_method'>
                      <option value="">Choose Payment Method</option>
                      <option value="pos">POS</option>
                      <option value="bank transfer">Bank Transfer</option>
                      <option value="cash">Cash</option>
                      <option value="flutterwave">Flutterwave (Online)</option>
                  </select>
                  @error('form.payment_method')
                  <span class="text-danger fs-6">{{$message}}</span>
              @enderror 
              </div>
                <div class="modal-footer">
                <button type="submit" class="btn btn-primary" wire:loading.remove>
                    {{$mode}}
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


    <div wire:ignore.self class="modal fade" id="editbook" tabindex="-1" aria-labelledby="bookModal">
        <div class="modal-dialog" role="document">
          <div class="modal-content">
            <div class="modal-header d-flex align-items-center">
              <h4 class="modal-title" id="bookModal">
                Update reservation - Guest Info
              </h4>
              <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
              <form wire:submit='updateBooking' class="mt-3 form-horizontal">
                <div class="mb-3">
                    <label class="form-label">Name</label>
                    <input type="text" class="form-control @error('form.name') is-invalid @enderror" wire:model="form.name" autofocus>
                    @error('form.name')
                    <div class="invalid-feedback">{{$message}}</div>
                    @enderror
                </div>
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
                <div class="mb-3">
                    <label class="form-label">Date of Birth</label>
                    <input type="date" class="form-control @error('form.dob') is-invalid @enderror" wire:model="form.dob" autofocus>
                    @error('form.dob')
                    <div class="invalid-feedback">{{$message}}</div>
                    @enderror
                </div>
                <div class="mb-3">
                  <label for="ID type" class="form-label ">ID type:</label>
                  <select class="form-select fw-semibold form-control @error('form.id_type') is-invalid @enderror" wire:model='form.id_type'>
                        <option value="">Choose ID</option>
                        <option value="passport">Passport</option>
                        <option value="national id">National ID</option>
                        <option value="driving license">Driving License</option>
                        <option value="voters card">Voters Card</option>
                  </select>
                  @error('form.id_type')
                  <div class="invalid-feedback">{{$message}}</div>
                  @enderror
                </div>
                <div class="mb-3">
                    <label class="form-label">ID number</label>
                    <input type="text" class="form-control @error('form.id_no') is-invalid @enderror" wire:model="form.id_no" autofocus>
                    @error('form.id_no')
                    <div class="invalid-feedback">{{$message}}</div>
                    @enderror
                  </div>
                <div class="mb-3">
                  <label for="ID type" class="form-label">Country:</label>
                  <select wire:model="form.country" class="form-control @error('form.country') is-invalid @enderror" type="text" >
                    @foreach (config('countries') as $countries)
                         <option value="{{$countries}}">{{$countries}}</option>
                     @endforeach
                 </select>
                 @error('form.country')
                 <div class="invalid-feedback">{{$message}}</div>
                 @enderror
                </div>
                <div class="mb-3">
                    <label class="form-label">Phone</label>
                    <input type="tel" class="form-control @error('form.phone') is-invalid @enderror" wire:model="form.phone" autofocus>
                    @error('form.phone')
                    <div class="invalid-feedback">{{$message}}</div>
                    @enderror
                </div>
                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" class="form-control @error('form.email') is-invalid @enderror" wire:model="form.email" autofocus>
                    @error('form.email')
                    <div class="invalid-feedback">{{$message}}</div>
                    @enderror
                </div>
    
                <h3>Booking details</h3>
                <div class="mb-3">
                  <label for="Room No" class="form-label">Room</label>
                  <select class="form-control fw-semibold @error('form.room') is-invalid @enderror" wire:model.blur='form.room'>
                    <option value="">Choose Room</option>
                    @foreach ($rooms as $bookroom)
                         <option value="{{$bookroom->id}}">{{$bookroom->name}}</option>
                     @endforeach
                  </select>
                  @error('form.room')
                    <div class="invalid-feedback">{{$message}}</div>
                  @enderror
                </div>
                <div class="mb-3">
                    <label class="form-label">Check In</label>
                    <input type="date" class="form-control @error('form.check_in') is-invalid @enderror" wire:model.blur="form.check_in" autofocus>
                    @error('form.check_in')
                    <div class="invalid-feedback">{{$message}}</div>
                    @enderror
                </div>
                <div class="mb-3">
                    <label class="form-label">Check Out {{$days}}</label>
                    <input type="date" class="form-control @error('form.check_out') is-invalid @enderror" wire:model.blur="form.check_out" autofocus>
                    @error('form.check_out')
                    <div class="invalid-feedback">{{$message}}</div>
                    @enderror
                  </div>
                <div class="mb-3">
                    <label class="form-label">No of Guests</label>
                    <input type="number" min="1" class="form-control @error('form.no_of_guests') is-invalid @enderror" wire:model.blur="form.no_of_guests" autofocus>
                    @error('form.no_of_guests')
                    <div class="invalid-feedback">{{$message}}</div>
                    @enderror
                </div>
                <div class="mb-3">
                    <label class="form-label">Discount(%)</label>
                    <input readonly type="number" class="form-control @error('form.discount') is-invalid @enderror" wire:model="form.discount" autofocus>
                    @error('form.discount')
                    <div class="invalid-feedback">{{$message}}</div>
                    @enderror
                </div>
                <div class="mb-3">
                    <label class="form-label">Amount to pay</label>
                    <input type="number" class="form-control @error('form.amount_paid') is-invalid @enderror" wire:model="form.amount_paid" autofocus>
                    @error('form.amount_paid')
                    <div class="invalid-feedback">{{$message}}</div>
                    @enderror
                </div>
                <div class="modal-footer">
                  <button type="submit" class="btn btn-primary" wire:loading.remove>
                    Update reservation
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
   

    window.addEventListener('closeBookModal', event => {
      $("#book").modal('hide');
    })
    window.addEventListener('openBookModal', event => {
      $("#book").modal('show');
    })
    window.addEventListener('closeEditBookModal', event => {
      $("#editbook").modal('hide');
    })
    window.addEventListener('openEditBookModal', event => {
      $("#editbook").modal('show');
    })
</script>