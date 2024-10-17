<div class="body-wrapper">
    <div class="container-fluid">

    <div class="position-relative overflow-hidden">
        <div class="py-3">
          <div class="row align-items-center">
            <div class="col-9">
              <h4 class="fw-semibold mb-8">Room Type</h4>
              <nav aria-label="breadcrumb" class="mb-3">
                <ol class="breadcrumb bg-primary-subtle px-3 py-2 rounded">
                  <li class="breadcrumb-item">
                    <a href="{{route('admin.dashboard')}}" wire:navigate class="text-primary d-flex align-items-center">
                      Dashboard
                    </a>
                  </li>
                  <li class="breadcrumb-item active text-dark " aria-current="page">
                    Room Type
                  </li>
                </ol>
              </nav>
            </div>
          </div>
        </div>
    </div>

    <ul class="nav nav-pills p-3 mb-3 rounded align-items-center card flex-row">
             <li class="nav-item ms-auto">
              <a href="javascript:void(0)" class="btn btn-primary mt-4"  data-bs-toggle="modal" data-bs-target="#type">Add Room Type</a>
        </li>
    </ul>
    <div class="card ">
      <div class="card-body">
        <livewire:tables.room-type-table  theme="bootstrap-4" >
      </div>
    </div>
  </div>


  <div wire:ignore.self class="modal fade" id="type" tabindex="-1" aria-labelledby="addtype">
    <div class="modal-dialog" role="document">
      <div class="modal-content">
        <div class="modal-header d-flex align-items-center">
          <h4 class="modal-title" id="addtype">
              Add Room Type
          </h4>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <form wire:submit='addType' class="mt-3 form-horizontal">
            <div class="mb-3">
                <label class="form-label">Name</label>
                <input type="text" class="form-control @error('form.name') is-invalid @enderror" wire:model="form.name" autofocus>
                @error('form.name')
                <div class="invalid-feedback">{{$message}}</div>
                @enderror
              </div>
            <div class="modal-footer">
                <button type="submit" class="btn btn-primary" wire:loading.remove>
                  Add type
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

  <div wire:ignore.self class="modal fade" id="edittype" tabindex="-1" aria-labelledby="edittype">
    <div class="modal-dialog" role="document">
      <div class="modal-content">
        <div class="modal-header d-flex align-items-center">
          <h4 class="modal-title" id="exampleModalLabel1">
              Edit Room Type
          </h4>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <form wire:submit='updateType' class="mt-3 form-horizontal">
            <div class="mb-3">
              <label class="form-label">Name</label>
              <input type="text" class="form-control @error('form.name') is-invalid @enderror" wire:model="form.name" autofocus>
              @error('form.name')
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
    window.addEventListener('openEditTypeModal', event => {
      $("#edittype").modal('show');
    })

    window.addEventListener('closeEditTypeModal', event => {
      $("#edittype").modal('hide');
    })

    window.addEventListener('closeAddTypeModal', event => {
      $("#type").modal('hide');
    })
</script>