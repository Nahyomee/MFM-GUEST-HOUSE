<div class="body-wrapper">
    <div class="container-fluid">

    <div class="position-relative overflow-hidden">
        <div class="py-3">
          <div class="row align-items-center">
            <div class="col-9">
              <h4 class="fw-semibold mb-8">My Rooms</h4>
              <nav aria-label="breadcrumb" class="mb-3">
                <ol class="breadcrumb bg-primary-subtle px-3 py-2 rounded">
                  <li class="breadcrumb-item">
                    <a href="{{route('dashboard')}}" wire:navigate class="text-primary d-flex align-items-center">
                      Dashboard
                    </a>
                  </li>
                  <li class="breadcrumb-item active text-dark " aria-current="page">
                    My Rooms
                  </li>
                </ol>
              </nav>
            </div>
          </div>
        </div>
      </div>

    <ul class="nav nav-pills p-3 mb-3 rounded align-items-center card flex-row">
        <li class="nav-item ms-auto">
                <a href="javascript:void(0)" class="btn btn-primary mt-4">Request</a>
        </li>
    </ul>
    <div class="card ">
      <div class="card-body">
        <livewire:tables.guest.rooms-table theme="bootstrap-4" user="{{auth()->user()->id}}">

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
    </script>
  