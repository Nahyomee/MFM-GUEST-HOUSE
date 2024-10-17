<div class="body-wrapper">
    <div class="container-fluid">

    <div class="position-relative overflow-hidden">
        <div class="py-3">
          <div class="row align-items-center">
            <div class="col-9">
              <h4 class="fw-semibold mb-8">Front Desk Staff</h4>
              <nav aria-label="breadcrumb" class="mb-3">
                <ol class="breadcrumb bg-primary-subtle px-3 py-2 rounded">
                  <li class="breadcrumb-item">
                    <a href="{{route('admin.dashboard')}}" wire:navigate class="text-primary d-flex align-items-center">
                      Dashboard
                    </a>
                  </li>
                  <li class="breadcrumb-item active text-dark " aria-current="page">
                    Front Desk Staff
                  </li>
                </ol>
              </nav>
            </div>
          </div>
        </div>
    </div>

    <ul class="nav nav-pills p-3 mb-3 rounded align-items-center card flex-row">
             <li class="nav-item ms-auto">
              <a href="javascript:void(0)" class="btn btn-primary mt-4"  data-bs-toggle="modal" data-bs-target="#staff">Add Staff</a>
        </li>
    </ul>
    <div class="card ">
      <div class="card-body">
        <livewire:tables.front-desk-table  theme="bootstrap-4" >
      </div>
    </div>
  </div>


  <div wire:ignore.self class="modal fade" id="staff" tabindex="-1" aria-labelledby="exampleModalLabel1">
    <div class="modal-dialog" role="document">
      <div class="modal-content">
        <div class="modal-header d-flex align-items-center">
          <h4 class="modal-title" id="exampleModalLabel1">
              Add Front Desk Staff
          </h4>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <form wire:submit='addFrontDesk' class="mt-3 form-horizontal">
            <div class="mb-3">
              <label class="form-label">Name</label>
              <input type="text" class="form-control @error('form.name') is-invalid @enderror" wire:model="form.name" autofocus>
              @error('form.name')
              <div class="invalid-feedback">{{$message}}</div>
              @enderror
            </div>
            <div class="mb-3">
              <label for="email" class="form-label">Email</label>
              <input type="email" wire:model="form.email" class="form-control @error('form.email') is-invalid @enderror""/>
              @error('form.email')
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
                <label for="phone" class="form-label">Phone Number</label>
                <input type="tel" wire:model="form.phone" class="form-control @error('form.phone') is-invalid @enderror""/>
                @error('form.phone')
                <div class="invalid-feedback">{{$message}}</div>
                @enderror
            </div>
            <div class="mb-3">
                <label for="email" class="form-label">Country</label>
                <select wire:model="form.country" id="country" class="form-control @error('form.country') is-invalid @enderror"" type="text" name="country">
                    @foreach (config('countries') as $countries)
                         <option value="{{$countries}}">{{$countries}}</option>
                     @endforeach
                 </select>
                 @error('form.country')
                 <div class="invalid-feedback">{{$message}}</div>
                 @enderror
            </div>
            <div class="mb-3">
                <label for="password" class="form-label">Password</label>
                <input type="password" wire:model="form.password" class="form-control @error('form.password') is-invalid @enderror""/>
                @error('form.password')
                <div class="invalid-feedback">{{$message}}</div>
                @enderror
            </div>
            <div class="mb-3">
                <label for="password" class="form-label">Confirm Password</label>
                <input type="password" wire:model="form.password_confirmation" class="form-control @error('form.password_confirmation') is-invalid @enderror""/>
                @error('form.password_confirmation')
                <div class="invalid-feedback">{{$message}}</div>
                @enderror
            </div>

            <div class="modal-footer">
                <button type="submit" class="btn btn-primary" wire:loading.remove>
                  Add staff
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

  <div wire:ignore.self class="modal fade" id="edituser" tabindex="-1" aria-labelledby="edituser">
    <div class="modal-dialog" role="document">
      <div class="modal-content">
        <div class="modal-header d-flex align-items-center">
          <h4 class="modal-title" id="exampleModalLabel1">
              Edit Front Desk Staff
          </h4>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <form wire:submit='updateFrontDesk' class="mt-3 form-horizontal">
            <div class="mb-3">
              <label class="form-label">Name</label>
              <input type="text" class="form-control @error('form.name') is-invalid @enderror" wire:model="form.name" autofocus>
              @error('form.name')
              <div class="invalid-feedback">{{$message}}</div>
              @enderror
            </div>
            <div class="mb-3">
              <label for="email" class="form-label">Email</label>
              <input type="email" wire:model="form.email" class="form-control @error('form.email') is-invalid @enderror""/>
              @error('form.email')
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
                <label for="phone" class="form-label">Phone Number</label>
                <input type="tel" wire:model="form.phone" class="form-control @error('form.phone') is-invalid @enderror""/>
                @error('form.phone')
                <div class="invalid-feedback">{{$message}}</div>
                @enderror
            </div>
            <div class="mb-3">
                <label for="email" class="form-label">Country</label>
                <select wire:model="form.country" id="country" class="form-control @error('form.country') is-invalid @enderror"" type="text" name="country">
                    @foreach (config('countries') as $countries)
                         <option value="{{$countries}}">{{$countries}}</option>
                     @endforeach
                 </select>
                 @error('form.country')
                 <div class="invalid-feedback">{{$message}}</div>
                 @enderror
            </div>
            <div class="mb-3">
                <label for="password" class="form-label">Password</label>
                <input type="password" wire:model="form.password" class="form-control @error('form.password') is-invalid @enderror""/>
                @error('form.password')
                <div class="invalid-feedback">{{$message}}</div>
                @enderror
            </div>
            <div class="mb-3">
                <label for="password" class="form-label">Confirm Password</label>
                <input type="password" wire:model="form.password_confirmation" class="form-control @error('form.password_confirmation') is-invalid @enderror""/>
                @error('form.password_confirmation')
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
    window.addEventListener('openEditUserModal', event => {
      $("#edituser").modal('show');
    })

    window.addEventListener('closeEditUserModal', event => {
      $("#edituser").modal('hide');
    })

    window.addEventListener('closeAddUserModal', event => {
      $("#staff").modal('hide');
    })
</script>