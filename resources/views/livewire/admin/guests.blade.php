<div class="body-wrapper">
    <div class="container-fluid">

        <div class="position-relative overflow-hidden">
            <div class="py-3">
              <div class="row align-items-center">
                <div class="col-9">
                  <h4 class="fw-semibold mb-8">Guests</h4>
                  <nav aria-label="breadcrumb" class="mb-3">
                    <ol class="breadcrumb bg-primary-subtle px-3 py-2 rounded">
                      <li class="breadcrumb-item">
                        <a href="{{route('admin.dashboard')}}" wire:navigate class="text-primary d-flex align-items-center">
                          Dashboard
                        </a>
                      </li>
                      <li class="breadcrumb-item active text-dark " aria-current="page">
                        Guests
                      </li>
                    </ol>
                  </nav>
                </div>
              </div>
            </div>
        </div>

    <div class="card ">
        <div class="card-body">

            <livewire:tables.booked-table theme="bootstrap-4" status="checked_in">
        </div>
    </div>
  </div>


  <div class="modal fade" id="details" tabindex="-1" aria-labelledby="exampleModalLabel1">
    <div class="modal-dialog" role="document">
      <div class="modal-content">
        <div class="modal-header d-flex align-items-center">
          <h4 class="modal-title" id="exampleModalLabel1">
            Guest Info
          </h4>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <form class="mt-3 form-horizontal">
            <div class="mb-3">
              <label for="Name" class="form-label">Name:</label>
              <input type="text" class="form-control" />
            </div>
            <div class="mb-3">
                <label for="Gender" class="form-label">Gender:</label>
                <select class="form-select fw-semibold">
                    <option value="1">Male</option>
                    <option value="2">Female</option>
                </select>
            </div>
            <div class="mb-3">
              <label for="Date of birth" class="form-label">Date of birth:</label>
              <input type="date" class="form-control" />
            </div>
            <div class="mb-3">
              <label for="ID type" class="form-label">ID type:</label>
              <select class="form-select fw-semibold">
                    <option value="1">Male</option>
                    <option value="2">Female</option>
              </select>
            </div>
            <div class="mb-3">
              <label for="ID number" class="form-label">ID number:</label>
              <input type="text" class="form-control" />
            </div>
            <div class="mb-3">
              <label for="ID type" class="form-label">Nationality:</label>
              <select class="form-select fw-semibold">
                    <option value="1">Nigeria</option>
              </select>
            </div>
            <div class="mb-3">
              <label for="Phone" class="form-label">Phone:</label>
              <input type="text" class="form-control" />
            </div>
            <div class="mb-3">
              <label for="Email" class="form-label">Email:</label>
              <input type="email" class="form-control" />
            </div>

            <h3>Booking details</h3>
            <div class="mb-3">
              <label for="Room type" class="form-label">Room type:</label>
              <select class="form-select fw-semibold">
                    <option value="1">Type</option>
              </select>
            </div>
            <div class="mb-3">
              <label for="Room No" class="form-label">Room No</label>
              <select class="form-select fw-semibold">
                    <option value="1">Type</option>
              </select>
            </div>
            <div class="mb-3">
              <label for="Check in" class="form-label">Check in</label>
              <input type="date" class="form-control" />
            </div>
            <div class="mb-3">
              <label for="Check out" class="form-label">Check out</label>
              <input type="date" class="form-control" />
            </div>
            <div class="mb-3">
              <label for="Duration" class="form-label">Duration:</label>
              <input type="text" class="form-control" />
            </div>
            <div class="mb-3">
              <label for="No of guest" class="form-label">No of guest:</label>
              <input type="text" class="form-control" />
            </div>
            <div class="mb-3">
              <label for="Discount" class="form-label">Discount:</label>
              <input type="text" class="form-control" />
            </div>
            <div class="mb-3">
              <label for="Amount paid" class="form-label">Amount paid:</label>
              <input type="text" class="form-control" />
            </div>
            <div class="mb-3">
              <label for="Status" class="form-label">Status</label>
              <select class="form-select fw-semibold">
                    <option value="1">Status</option>
              </select>
            </div>
          </form>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn bg-danger-subtle text-danger " data-bs-dismiss="modal">
            Close
          </button>
          <button type="button" class="btn btn-primary">
            Book
          </button>
        </div>
      </div>
    </div>
  </div>
</div>