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
                            <a href="{{route('admin.dashboard')}}" wire:navigate class="text-primary d-flex align-items-center">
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
        <ul class="nav nav-pills p-3 mb-3 rounded align-items-center card flex-row">
              <div class="d-flex align-items-center">
                    <h5 class="fw-semibold mb-0 fs-5 text-center">{{date('l, F d, Y')}}</h5>
              </div>   
              
          </ul>

        <livewire:admin.dashboard.daily-statistics>

        <div class="row">
            <livewire:admin.dashboard.occupancy-statistics>

            <div class="col-lg-4 d-flex align-items-stretch">
                <div class="card w-100">
                    <div class="card-body">
                        <h5 class="card-title fw-semibold">Customers feedback</h5>
                        <?php for($i=0; $i<5; $i++){?>
                        <div class="mt-9 py-6 d-flex align-items-center">                        
                            <div class="ms-3">
                                <h6 class="mb-0 fw-semibold">Mark</h6>
                                <span class="fs-3">Great Staffs.</span>
                            </div>
                            <div class="ms-auto">
                                <span class="fs-2">R023</span>
                            </div>
                        </div>
                        <?php } ?>
                    </div>
                </div>
            </div>
         </div>

         <div class="card">
          <div class="card-header">
            <h5 class="card-title">Latest reservations</h5>

          </div>
          <div class="card-body">

            <livewire:tables.transaction-table  theme="bootstrap-4">
          </div>
         </div>
      </div>

      @push('scripts')
        <script>
          function book(){
            Livewire.dispatch('book-room')
          }
          function reserve(){
            Livewire.dispatch('reserve-room')
          }
        </script>
      @endpush