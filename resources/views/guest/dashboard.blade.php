<x-app-layout>
    <div class="body-wrapper">
        <div class="container-fluid">
        <ul class="nav nav-pills p-3 mb-3 rounded align-items-center card flex-row">
              <div class="d-flex align-items-center">
                    <h5 class="fw-semibold mb-0 fs-5 text-center">{{date('l, F d, Y')}}</h5>
              </div>           
              <li class="nav-item ms-auto">
                    <a href="javascript:void(0)" class="btn btn-primary"  onclick="book()">Book room</a>
                    <a href="javascript:void(0)" class="btn btn-primary"  onclick="reserve()">Reserve room</a>
                    <a href="javascript:void(0)" class="btn btn-primary"  onclick="requestService()">Request</a>
             </li>
              
          </ul>

        <livewire:guest.dashboard.statistics>


        <livewire:guest.dashboard.rooms>

        <div class="row">
            <livewire:guest.dashboard.review>

            <div class="col-lg-4 d-flex align-items-stretch">
                <div class="card w-100">
                    <div class="card-body">
                        <h5 class="card-title fw-bold">Extra Services</h5>
                        @php
                          $someServices = \App\Models\Service::limit(4)->get();
                        @endphp
                        @foreach($someServices as $s)
                        <div class="mt-9 py-6 d-flex align-items-center">                        
                            <div class="ms-3">
                                <h6 class="mb-0 fw-semibold">{{$s->name}}</h6>
                                <span class="fs-3">₦{{number_format($s->price,2)}}</span>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
         </div>

         <div class="card">
          <div class="card-header">
            <h5 class="card-title">Latest reservations</h5>

          </div>
          <div class="card-body">

            <livewire:tables.guest.transaction-table  theme="bootstrap-4" status="latest">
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
          function requestService(){
            Livewire.dispatch('make-request')
          }
        </script>
      @endpush
</x-app-layout>
