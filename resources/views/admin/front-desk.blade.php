<x-layouts.admin>

    <x-slot:title>
        Front Desk
    </x-slot:title>
    <div class="body-wrapper">
        <div class="container-fluid">

        <div class="position-relative overflow-hidden">
            <div class="py-3">
              <div class="row align-items-center">
                <div class="col-9">
                  <h4 class="fw-semibold mb-8">Front Desk</h4>
                </div>
              </div>
            </div>
          </div>

        <div class="card ">
          <div class="card-body datatables">
            <ul class="nav nav-pills p-3 mb-3 rounded align-items-center card flex-row nav-tabs" role="tablist">
             {{--    <li class="nav-item">
                    <a class="nav-link rounded active" data-bs-toggle="tab" href="#Booking" role="tab">
                    <span>New Booking</span>
                    </a>
                </li> --}}
                <li class="nav-item">
                    <a class="nav-link rounded active" data-bs-toggle="tab" href="#Reservations" role="tab">
                    <span>Reservations</span>
                    </a>
                </li>
                <li class="nav-item">
                  <a class="nav-link rounded" data-bs-toggle="tab" href="#Bookings" role="tab">
                  <span>Bookings</span>
                  </a>
              </li>
               
            </ul>
          <div class="tab-content mt-3">

           {{--  <div class="tab-pane " id="Booking" role="tabpanel">
               <livewire:admin.new-booking>
            </div> --}}

            <div class="tab-pane active" id="Reservations" role="tabpanel">
                <livewire:tables.reserved-table theme="bootstrap-4" />

            </div>

            <div class="tab-pane" id="Bookings" role="tabpanel">
              <livewire:tables.booked-table theme="bootstrap-4" />

            </div>
          </div>
        </div>
      </div>
        </div>
</x-layouts.admin>
