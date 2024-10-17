<div wire:ignore.self class="tab-pane" id="Discount" role="tabpanel">
    <ul class="nav nav-pills p-3 mb-3 rounded align-items-center card flex-row  bg-primary-subtle">
        <li class="nav-item">                          
        </li>
        <li class="nav-item ms-auto">
              <a href="javascript:void(0)" class="btn btn-primary mt-4"  data-bs-toggle="modal" data-bs-target="#adddiscount">Add Discount</a>
        </li>
    </ul>
    <livewire:tables.discount-table  theme="bootstrap-4">

    <div wire:ignore.self class="modal fade" id="adddiscount" tabindex="-1" aria-labelledby="adddiscount">
        <div class="modal-dialog" role="document">
          <div class="modal-content">
            <div class="modal-header d-flex align-items-center">
              <h4 class="modal-title" id="exampleModalLabel1">
                  Add Discount
              </h4>
              <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
              <form wire:submit='addDiscount' class="mt-3 form-horizontal">
                
                <div class="mb-3">
                  <label class="form-label">Discount Name</label>
                  <input type="text" class="form-control @error('form.name') is-invalid @enderror" wire:model="form.name" autofocus>
                  @error('form.name')
                  <div class="invalid-feedback">{{$message}}</div>
                  @enderror
                </div>
                <div class="mb-3">
                  <label for="percentage" class="form-label">Percentage (%)</label>
                  <input type="number" wire:model="form.percentage" min="1" max="100" class="form-control @error('form.percentage') is-invalid @enderror"/>
                  @error('form.percentage')
                  <div class="invalid-feedback">{{$message}}</div>
                  @enderror
                </div>
                <div class="mb-3">
                    <label for="email" class="form-label">Room Type</label>
                    <select wire:model="form.room_type" class="form-control @error('form.room_type') is-invalid @enderror" type="text" name="room_type">
                        <option value="">Choose Room Type</option>
                        @foreach ($room_types as $roomType)
                             <option value="{{$roomType->id}}">{{$roomType->name}}</option>
                         @endforeach
                     </select>
                     @error('form.room_type')
                     <div class="invalid-feedback">{{$message}}</div>
                     @enderror
                </div>
                <div class="mb-3">
                    <label for="start_date" class="form-label">Start Date</label>
                    <input type="date" wire:model="form.start_date" class="form-control @error('form.start_date') is-invalid @enderror"/>
                    @error('form.start_date')
                    <div class="invalid-feedback">{{$message}}</div>
                    @enderror
                </div>   
                <div class="mb-3">
                    <label for="end_date" class="form-label">End Date</label>
                    <input type="date" wire:model="form.end_date" class="form-control @error('form.end_date') is-invalid @enderror"/>
                    @error('form.end_date')
                    <div class="invalid-feedback">{{$message}}</div>
                    @enderror
                </div>   
                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary" wire:loading.remove>
                      Add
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

    <div wire:ignore.self class="modal fade" id="editdiscount" tabindex="-1" aria-labelledby="editdiscount">
        <div class="modal-dialog" role="document">
          <div class="modal-content">
            <div class="modal-header d-flex align-items-center">
              <h4 class="modal-title" id="exampleModalLabel1">
                  Edit Discount
              </h4>
              <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
              <form wire:submit='updateDiscount' class="mt-3 form-horizontal">
                
                <div class="mb-3">
                  <label class="form-label">Discount Name</label>
                  <input type="text" class="form-control @error('form.name') is-invalid @enderror" wire:model="form.name" autofocus>
                  @error('form.name')
                  <div class="invalid-feedback">{{$message}}</div>
                  @enderror
                </div>
                <div class="mb-3">
                  <label for="percentage" class="form-label">Percentage (%)</label>
                  <input type="number" wire:model="form.percentage" min="1" max="100" class="form-control @error('form.percentage') is-invalid @enderror"/>
                  @error('form.percentage')
                  <div class="invalid-feedback">{{$message}}</div>
                  @enderror
                </div>
                <div class="mb-3">
                    <label for="email" class="form-label">Room Type</label>
                    <select wire:model="form.room_type" class="form-control @error('form.room_type') is-invalid @enderror" type="text" name="room_type">
                        <option value="">Choose Room Type</option>
                        @foreach ($room_types as $roomType)
                             <option value="{{$roomType->id}}">{{$roomType->name}}</option>
                         @endforeach
                     </select>
                     @error('form.room_type')
                     <div class="invalid-feedback">{{$message}}</div>
                     @enderror
                </div>
                <div class="mb-3">
                    <label for="start_date" class="form-label">Start Date</label>
                    <input type="date" wire:model="form.start_date" class="form-control @error('form.start_date') is-invalid @enderror"/>
                    @error('form.start_date')
                    <div class="invalid-feedback">{{$message}}</div>
                    @enderror
                </div>   
                <div class="mb-3">
                    <label for="end_date" class="form-label">End Date</label>
                    <input type="date" wire:model="form.end_date" class="form-control @error('form.end_date') is-invalid @enderror"/>
                    @error('form.end_date')
                    <div class="invalid-feedback">{{$message}}</div>
                    @enderror
                </div>   
                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary" wire:loading.remove>
                      Update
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


<script>
    window.addEventListener('openEditDiscountModal', event => {
      $("#editdiscount").modal('show');
    })

    window.addEventListener('closeEditDiscountModal', event => {
      $("#editdiscount").modal('hide');
    })

    window.addEventListener('closeAddDiscountModal', event => {
      $("#adddiscount").modal('hide');
    })
    window.addEventListener('openAddDiscountModal', event => {
      $("#adddiscount").modal('show');
    })
</script>