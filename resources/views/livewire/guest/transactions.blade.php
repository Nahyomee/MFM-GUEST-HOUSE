<div class="body-wrapper">
    <div class="container-fluid">

    <div class="position-relative overflow-hidden">
        <div class="py-3">
          <div class="row align-items-center">
            <div class="col-9">
              <h4 class="fw-semibold mb-8">Transactions</h4>
              <nav aria-label="breadcrumb" class="mb-3">
                <ol class="breadcrumb bg-primary-subtle px-3 py-2 rounded">
                  <li class="breadcrumb-item">
                    <a href="{{route('dashboard')}}" wire:navigate class="text-primary d-flex align-items-center">
                      Dashboard
                    </a>
                  </li>
                  <li class="breadcrumb-item active text-dark " aria-current="page">
                    Transactions
                  </li>
                </ol>
              </nav>
            </div>
          </div>
        </div>
    </div>

    <div class="card ">
      <div class="card-body">
        <livewire:tables.guest.transaction-table theme="bootstrap-4" user="{{auth()->user()->id}}">
      </div>
    </div>
  </div>

</div>