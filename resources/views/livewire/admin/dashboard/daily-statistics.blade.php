<div  class="col-lg-12 d-flex align-items-stretch">
    <div class="card w-100 overflow-hidden shadow-none">
     <div class="card-body position-relative pt-5">
       <div class="row">
        <div class="col-12">
            <div class="d-flex align-items-center pt-3 pb-3">
                <div class="border-end ps-4 pe-4 border-muted border-opacity-10 border-2">
                    <div class="d-flex flex-row">
                      <div class="round-40 rounded-circle text-white d-flex align-items-center justify-content-center text-bg-indigo">
                        <i class="ti ti-credit-card fs-6"></i>
                      </div>
                      <div class="ms-3 align-self-center">
                        <h4 class="mb-0 fs-5">Today's</h4>
                        <span class="text-indigo fw-bold">Check-in</span>
                      </div>
                      <div class="ms-3 align-self-right">
                        <h2 class="fs-7 mb-0 fw-bold">{{$todayCheckIn}}</h2>
                      </div>
                    </div>
                </div>
                <div class="border-end ps-4 pe-4 border-muted border-opacity-10 border-2">
                  <div class="d-flex flex-row">
                    <div class="round-40 rounded-circle text-white d-flex align-items-center justify-content-center text-bg-danger">
                      <i class="ti ti-credit-card fs-6"></i>
                    </div>
                    <div class="ms-3 align-self-center">
                      <h4 class="mb-0 fs-5">Today's</h4>
                      <span class="text-danger fw-bold">Check-out</span>
                    </div>
                    <div class="ms-3 align-self-right">
                      <h2 class="fs-7 mb-0 fw-bold">{{$todayCheckOut}}</h2>
                    </div>
                  </div>
                </div>
                <div class="border-end ps-4 pe-4 border-muted border-opacity-10 border-2">
                  <div class="d-flex flex-row">
                    <div class="round-40 rounded-circle text-white d-flex align-items-center justify-content-center text-bg-primary">
                      <i class="ti ti-credit-card fs-6"></i>
                    </div>
                    <div class="ms-3 align-self-center">
                      <h4 class="mb-0 fs-5">Total</h4>
                      <span class="text-primary fw-bold">Available room</span>
                    </div>
                    <div class="ms-3 align-self-right">
                      <h2 class="fs-7 mb-0 fw-bold">{{$availableRoom}}</h2>
                    </div>
                  </div>
                </div>
                <div class="ps-4">
                  <div class="d-flex flex-row">
                    <div class="round-40 rounded-circle text-white d-flex align-items-center justify-content-center text-bg-warning">
                      <i class="ti ti-credit-card fs-6"></i>
                    </div>
                    <div class="ms-3 align-self-center">
                      <h4 class="mb-0 fs-5">Total</h4>
                      <span class="text-warning fw-bold">Occupied room</span>
                    </div>
                    <div class="ms-3 align-self-right">
                      <h2 class="fs-7 mb-0 fw-bold">{{$occupied}}</h2>
                    </div>
                  </div>
                   
                </div>
            </div>
        </div>
        <div class="col-sm-5">
            <div class="welcome-bg-img mb-n7 text-end">
            <img src="../assets/images/backgrounds/welcome-bg.svg" alt="modernize-img" class="img-fluid">
            </div>
        </div>
        </div>
    </div>
    </div>
</div>