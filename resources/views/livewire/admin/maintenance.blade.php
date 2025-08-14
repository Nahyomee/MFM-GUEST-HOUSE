<div class="body-wrapper">
    <div class="container-fluid">

    <div class="position-relative overflow-hidden">
        <div class="py-3">
          <div class="row align-items-center">
            <div class="col-9">
              <h4 class="fw-semibold mb-8">Maintenance</h4>
              <nav aria-label="breadcrumb" class="mb-3">
                <ol class="breadcrumb bg-primary-subtle px-3 py-2 rounded">
                  <li class="breadcrumb-item">
                    <a href="{{route('admin.dashboard')}}" wire:navigate class="text-primary d-flex align-items-center">
                      Dashboard
                    </a>
                  </li>
                  <li class="breadcrumb-item active text-dark " aria-current="page">
                    Maintenance
                  </li>
                </ol>
              </nav>
            </div>
          </div>
        </div>
    </div>

    <ul class="nav nav-pills p-3 mb-3 rounded align-items-center card flex-row">
             <li class="nav-item ms-auto">
              <a href="javascript:void(0)" class="btn btn-primary mt-4"  data-bs-toggle="modal" data-bs-target="#maintenance">Add Maintenance</a>
        </li>
    </ul>
    <div class="card ">
      <div class="card-body">
        <livewire:tables.maintenance-table  theme="bootstrap-4" >
      </div>
    </div>
  </div>


  <div wire:ignore.self class="modal fade" id="maintenance" tabindex="-1" aria-labelledby="maintenance">
    <div class="modal-dialog" role="document">
      <div class="modal-content">
        <div class="modal-header d-flex align-items-center">
          <h4 class="modal-title" id="maintenance">
              Add Maintenance
          </h4>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <form wire:submit='addMaintenance' class="mt-3 form-horizontal">
            <div class="mb-3">
                <label class="form-label">Type</label>
                <input type="text" placeholder="(Plumbing, Electrical, etc)" class="form-control @error('form.type') is-invalid @enderror" wire:model="form.type" autofocus>
                @error('form.type')
                <div class="invalid-feedback">{{$message}}</div>
                @enderror
            </div>
            <div class="mb-3">
                <label class="form-label">Person</label>
                <input type="text" placeholder="Name of the person" class="form-control @error('form.person') is-invalid @enderror" wire:model="form.person" autofocus>
                @error('form.person')
                <div class="invalid-feedback">{{$message}}</div>
                @enderror
            </div>
            <div class="mb-3">
                  <label class="form-label">Activity</label>
                  <textarea class="form-control p-7 @error('form.activity') is-invalid @enderror" wire:model='form.activity' id="exampleInputText29" cols="20" rows="1" placeholder="Description"></textarea>
  
                  @error('form.activity')
                  <div class="invalid-feedback">{{$message}}</div>
                  @enderror
            </div>
            <div class="mb-3">
                <label class="form-label">Date</label>
                <input type="date" class="form-control @error('form.date') is-invalid @enderror" wire:model="form.date" autofocus>
                @error('form.date')
                <div class="invalid-feedback">{{$message}}</div>
                @enderror
            </div>
  
            <div class="modal-footer">
                <button type="submit" class="btn btn-primary" wire:loading.remove>
                  Add maintenance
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

  <div wire:ignore.self class="modal fade" id="editmaintenance" tabindex="-1" aria-labelledby="editmaintenance">
    <div class="modal-dialog" role="document">
      <div class="modal-content">
        <div class="modal-header d-flex align-items-center">
          <h4 class="modal-title" id="editmaintenance">
              Edit Maintenance
          </h4>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <form wire:submit='updateMaintenance' class="mt-3 form-horizontal">
            <div class="mb-3">
                <label class="form-label">Type</label>
                <input type="text" placeholder="(Plumbing, Electrical, etc)" class="form-control @error('form.type') is-invalid @enderror" wire:model="form.type" autofocus>
                @error('form.type')
                <div class="invalid-feedback">{{$message}}</div>
                @enderror
            </div>
            <div class="mb-3">
                <label class="form-label">Person</label>
                <input type="text" placeholder="Name of the person" class="form-control @error('form.person') is-invalid @enderror" wire:model="form.person" autofocus>
                @error('form.person')
                <div class="invalid-feedback">{{$message}}</div>
                @enderror
            </div>
            <div class="mb-3">
                  <label class="form-label">Activity</label>
                  <textarea class="form-control p-7 @error('form.activity') is-invalid @enderror" wire:model='form.activity' id="exampleInputText29" cols="20" rows="1" placeholder="Description"></textarea>
  
                  @error('form.activity')
                  <div class="invalid-feedback">{{$message}}</div>
                  @enderror
            </div>
            <div class="mb-3">
                <label class="form-label">Date</label>
                <input type="date" class="form-control @error('form.date') is-invalid @enderror" wire:model="form.date" autofocus>
                @error('form.date')
                <div class="invalid-feedback">{{$message}}</div>
                @enderror
            </div>
  
            <div class="modal-footer">
                <button type="submit" class="btn btn-primary" wire:loading.remove>
                  Update Maintenance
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
    window.addEventListener('openEditMaintenanceModal', event => {
      $("#editmaintenance").modal('show');
    })

    window.addEventListener('closeEditMaintenanceModal', event => {
      $("#editmaintenance").modal('hide');
    })

    window.addEventListener('closeAddMaintenanceModal', event => {
      $("#maintenance").modal('hide');
    })
</script>