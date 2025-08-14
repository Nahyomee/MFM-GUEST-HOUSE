<div class="body-wrapper">
    <div class="container-fluid">
        <div class="position-relative overflow-hidden">
            <div class="py-3">
              <div class="row align-items-center">
                <div class="col-9">
                  <h4 class="fw-semibold mb-8">Financial Records</h4>
                  <nav aria-label="breadcrumb" class="mb-3">
                    <ol class="breadcrumb bg-primary-subtle px-3 py-2 rounded">
                      <li class="breadcrumb-item">
                        <a href="{{route('admin.dashboard')}}" wire:navigate class="text-primary d-flex align-items-center">
                          Dashboard
                        </a>
                      </li>
                      <li class="breadcrumb-item active text-dark " aria-current="page">
                       Financial Records
                      </li>
                    </ol>
                  </nav>
                </div>
              </div>
            </div>
        </div>
    <ul class="nav nav-pills p-3 mb-3 rounded align-items-center card flex-row">
          <div class="d-flex align-items-center">
                <div class="form-vertical">
                  <label>Filter range:</label>
                    <select id='rangeSelect' class="form-control">
                      <option value="all">All</option>
                      <option value="today">Today</option>
                      <option value="week">This week</option>
                      <option value="month">This month</option>
                      <option value="year">This year</option>
                      <option value="custom">Custom</option>
                    </select>
                    <div id="customDateWrapper" style="display: none;" class="mt-2">
                        <input type="text" wire:model='daterange' id="daterange" class="form-control" placeholder="Select custom date range" readonly>
                    </div>
                    <div wire:loading>
                        Updating....
                    </div>
                </div>
              </div>   
              <li class="nav-item ms-auto">
                <div class="mt-2">
                    @if($range === 'today')
                        <span>You selected today.</span>
                    @elseif($range === 'week')
                        <span>You selected this week.</span>
                    @elseif($range === 'month')
                        <span>You selected this month.</span>
                    @elseif($range === 'year')
                        <span>You selected this year.</span>
                    @else
                        <span>Showing All data.</span>
                    @endif
                </div>
                <a href="javascript:void(0)" class="btn btn-primary"  data-bs-toggle="modal" data-bs-target="#record">Add Records</a>
      </li>
          
      </ul>

    <livewire:admin.dashboard.financial-statistics :range="$range" :daterange="$daterange"  :key="'range-'.$range">

     <div class="card">
      <div class="card-header">
        <h5 class="card-title">Financial records</h5>

      </div>
      <div class="card-body">

        <livewire:tables.financial-table  theme="bootstrap-4" :range="$range" :daterange="$daterange" :key="'trange-'.$range">
      </div>
     </div>
    </div>
    <div wire:ignore.self class="modal fade" id="record" tabindex="-1" aria-labelledby="record">
      <div class="modal-dialog" role="document">
        <div class="modal-content">
          <div class="modal-header d-flex align-items-center">
            <h4 class="modal-title" id="record">
                Add Record
            </h4>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body">
            <form wire:submit='addRecord' class="mt-3 form-horizontal">
              <div class="mb-3">
                  <label class="form-label">Type</label>
                  <select class="form-control fw-semibold @error('form.type') is-invalid @enderror" wire:model='form.type'>
                    <option value="">Choose Type</option>
                    <option value="income">Income</option>
                    <option value="expense">Expense</option>
                  </select>
                  @error('form.type')
                  <div class="invalid-feedback">{{$message}}</div>
                  @enderror
              </div>
              <div class="mb-3">
                  <label class="form-label">Category</label>
                  <input type="text" placeholder="(Salary, Sales etc)" class="form-control @error('form.category') is-invalid @enderror" wire:model="form.category" autofocus>
                  @error('form.category')
                  <div class="invalid-feedback">{{$message}}</div>
                  @enderror
              </div>
              <div class="mb-3">
                  <label for="amount" class="form-label">Amount</label>
                  <input type="number" wire:model="form.amount" class="form-control @error('form.amount') is-invalid @enderror"/>
                  @error('form.amount')
                  <div class="invalid-feedback">{{$message}}</div>
                  @enderror
              </div>
              <div class="mb-3">
                    <label class="form-label">Description</label>
                    <textarea class="form-control p-7 @error('form.description') is-invalid @enderror" wire:model='form.description' id="exampleInputText29" cols="20" rows="1" placeholder="Description"></textarea>
    
                    @error('form.description')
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
                    Add record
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


  @push('scripts')
    <script>
       window.addEventListener('closeAddRecordModal', event => {
      $("#record").modal('hide');
    })
    $('document').ready(function(){
        $('#rangeSelect').on('change', function () {
            if ($(this).val() === 'custom') {
                $('#customDateWrapper').show();
                // Initialize Flatpickr only once
                if (!$('#daterange').hasClass('flatpickr-input')) {
                    flatpickr("#daterange", {
                        mode: "range",
                        dateFormat: "Y-m-d",
                        onChange: function(selectedDates, dateStr, instance) {
                            if(selectedDates.length === 2){
                                console.log(selectedDates, dateStr)
                                Livewire.dispatch('dateRangeUpdated', { dateRange: dateStr });
                            }
                        }
                    });
                }
            } else {
                $('#customDateWrapper').hide();
                // Update $range immediately on non-custom select changes
                Livewire.dispatch('rangeChanged', {value: $(this).val()});
            }
        });

        // Trigger change on page load in case "custom" is pre-selected
        $('#rangeSelect').trigger('change');
    })

    </script>
  @endpush