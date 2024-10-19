<div class="body-wrapper">
    <div class="container-fluid">

    <div class="position-relative overflow-hidden">
        <div class="py-3">
          <div class="row align-items-center">
            <div class="col-9">
              <h4 class="fw-semibold mb-8">Service</h4>
              <nav aria-label="breadcrumb" class="mb-3">
                <ol class="breadcrumb bg-primary-subtle px-3 py-2 rounded">
                  <li class="breadcrumb-item">
                    <a href="{{route('admin.dashboard')}}" wire:navigate class="text-primary d-flex align-items-center">
                      Dashboard
                    </a>
                  </li>
                  <li class="breadcrumb-item active text-dark " aria-current="page">
                    Service
                  </li>
                </ol>
              </nav>
            </div>
          </div>
        </div>
    </div>

    <ul class="nav nav-pills p-3 mb-3 rounded align-items-center card flex-row">
             <li class="nav-item ms-auto">
              <a href="javascript:void(0)" class="btn btn-primary mt-4"  data-bs-toggle="modal" data-bs-target="#service">Add Service</a>
        </li>
    </ul>
    <div class="card ">
      <div class="card-body">
        <livewire:tables.service-table  theme="bootstrap-4" >
      </div>
    </div>
  </div>


  <div wire:ignore.self class="modal fade" id="service" tabindex="-1" aria-labelledby="addservice">
    <div class="modal-dialog" role="document">
      <div class="modal-content">
        <div class="modal-header d-flex align-items-center">
          <h4 class="modal-title" id="addservice">
              Add Service
          </h4>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <form wire:submit='addService' class="mt-3 form-horizontal">
            <div class="mb-3">
                <label class="form-label">Name</label>
                <input type="text" class="form-control @error('form.name') is-invalid @enderror" wire:model="form.name" autofocus>
                @error('form.name')
                <div class="invalid-feedback">{{$message}}</div>
                @enderror
            </div>
            <div class="mb-3">
                <label class="form-label">Price</label>
                <input type="number" min="100" class="form-control @error('form.price') is-invalid @enderror" wire:model="form.price" autofocus>
                @error('form.price')
                <div class="invalid-feedback">{{$message}}</div>
                @enderror
            </div>
            <div class="modal-footer">
                <button type="submit" class="btn btn-primary" wire:loading.remove>
                  Add service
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

  <div wire:ignore.self class="modal fade" id="editservice" tabindex="-1" aria-labelledby="editservice">
    <div class="modal-dialog" role="document">
      <div class="modal-content">
        <div class="modal-header d-flex align-items-center">
          <h4 class="modal-title" id="exampleModalLabel1">
              Edit Service
          </h4>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <form wire:submit='updateService' class="mt-3 form-horizontal">
            <div class="mb-3">
              <label class="form-label">Name</label>
              <input type="text" class="form-control @error('form.name') is-invalid @enderror" wire:model="form.name" autofocus>
              @error('form.name')
              <div class="invalid-feedback">{{$message}}</div>
              @enderror
            </div>
            <div class="mb-3">
                <label class="form-label">Price</label>
                <input type="number" min="100" class="form-control @error('form.price') is-invalid @enderror" wire:model="form.price" autofocus>
                @error('form.price')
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
    window.addEventListener('openEditServiceModal', event => {
      $("#editservice").modal('show');
    })

    window.addEventListener('closeEditServiceModal', event => {
      $("#editservice").modal('hide');
    })

    window.addEventListener('closeAddServiceModal', event => {
      $("#service").modal('hide');
    })
</script>