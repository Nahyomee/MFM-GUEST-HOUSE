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
                <li class="nav-item">
                    <a class="nav-link rounded active" data-bs-toggle="tab" href="#Booking" role="tab">
                    <span>New Booking</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link rounded" data-bs-toggle="tab" href="#Reservations" role="tab">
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

            <div class="tab-pane active" id="Booking" role="tabpanel">
                <div class="card-body bg-primary-subtle">
                   <div class="row">
                        <div class="col-sm-12 col-md-2">
                          <div class="mb-3">
                            <label class="form-label">Room Type</label>
                            <select class="form-select">
                              <option>All</option>
                              <option>Rooms</option>
                              <option>Hostel</option>
                            </select>
                          </div>
                        </div>
                        <div class="col-sm-12 col-md-3">
                          <div class="mb-3">
                            <label class="form-label">Check in</label>
                            <input type="date" class="form-control" />
                          </div>
                        </div>
                        <div class="col-sm-12 col-md-3">
                          <div class="mb-3">
                            <label class="form-label">Check Out</label>
                            <input type="date" class="form-control" />
                          </div>
                        </div>
                        <div class="col-sm-12 col-md-2">
                          <div class="mb-3">
                            <label class="form-label">Gender</label>
                            <select class="form-select">
                              <option>Male</option>
                              <option>Female</option>
                            </select>
                          </div>
                        </div>
                        <div class="col-sm-12 col-md-2">
                          <div class="mb-3">
                            <label class="form-label">Guest</label>
                            <input type="number" class="form-control" />
                          </div>
                        </div>
                      </div> 
                      <div class="text-end">
                        <button type="submit" class="btn btn-primary">Check Availabity</button>
                      </div>  
                </div>
                
                <div class="table-responsive mb-4 rounded-1 mt-4">
                    <table id="alt_pagination" class="table table-striped table-bordered display text-nowrap">
                      <thead class="text-dark fs-4">
                        <tr>
                          <th>
                            <h6 class="fs-4 fw-semibold mb-0">Room No</h6>
                          </th>
                          <th>
                            <h6 class="fs-4 fw-semibold mb-0">Room type</h6>
                          </th>
                          <th>
                            <h6 class="fs-4 fw-semibold mb-0">Room facility</h6>
                          </th>
                          <th>
                            <h6 class="fs-4 fw-semibold mb-0">Price</h6>
                          </th>
                          <th>
                            <h6 class="fs-4 fw-semibold mb-0">Status</h6>
                          </th>                      
                                              
                          <th></th>
                        </tr>
                      </thead>
                      <tbody>
    
                        <?php for($i=0; $i<15; $i++){?>
                        <tr>
                          <td>
                            <p class="mb-0 fw-bold">#5644</p>
                          </td>
                          <td>
                            <p class="mb-0 fw-normal">Royal room</p>
                          </td>                      
                          <td>
                            <p class="mb-0 fw-normal">(2) Full size bed, Ceiling Fan, AC, Shower. </p>
                          </td>                      
                          <td>
                            <p class="mb-0 fw-normal">₦25,000 </p>
                          </td>   
                          <td>
                            <span class="badge bg-success-subtle text-success">Confirmed</span>
                          </td>
                          <td>
                            <div class="dropdown dropstart">
                              <a href="javascript:void(0)" class="text-muted" id="dropdownMenuButton" data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="ti ti-dots-vertical fs-6"></i>
                              </a>
                              <ul class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                                <li>
                                  <a class="dropdown-item d-flex align-items-center gap-3" href="javascript:void(0)">
                                    <i class="fs-4 ti ti-edit"></i>Edit
                                  </a>
                                </li>
                                <li>
                                  <a class="dropdown-item d-flex align-items-center gap-3" href="javascript:void(0)">
                                    <i class="fs-4 ti ti-trash"></i>Delete
                                  </a>
                                </li>
                              </ul>
                            </div>
                          </td>
                        </tr>
                        <?php }?>
                      </tbody>
                    </table>
                </div>
            </div>

            <div class="tab-pane" id="Reservations" role="tabpanel">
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
