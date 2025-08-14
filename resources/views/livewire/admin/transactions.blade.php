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
                    <form class="form-vertical">
                      <label>Filter range:</label>
                        <select class="form-control">
                          <option>This week</option>
                          <option>This month</option>
                        </select>
                        {{-- <input id="range" type="date"> --}}
                  </div>   
                  <li class="nav-item ms-auto">
                    <a href="javascript:void(0)" class="btn btn-primary"  onclick="book()">Add Expense</a>
          </li>
              
          </ul>

        <livewire:admin.dashboard.finance-statistics>

         <div class="card">
          <div class="card-header">
            <h5 class="card-title">Latest transactions</h5>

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
          $('#range').flatpickr()
        </script>
      @endpush