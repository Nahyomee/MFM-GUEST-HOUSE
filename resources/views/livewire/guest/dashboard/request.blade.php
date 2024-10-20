<div>
    <div wire:ignore.self class="modal fade" id="request" tabindex="-1" aria-labelledby="requestModal">
        <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header d-flex align-items-center">
            <h4 class="modal-title" id="requestModal">
                Request Service</h4>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
            <form wire:submit='requestService' class="mt-3 form-horizontal">
                <div class="mb-3">
                    <label for="Service" class="form-label">Service</label>
                    <select class="form-control fw-semibold @error('form.service') is-invalid @enderror" wire:model.blur='form.service'>
                      <option value="">Choose Service</option>
                      @foreach ($services as $service)
                           <option value="{{$service->id}}">{{$service->name}}</option>
                       @endforeach
                    </select>
                    @error('form.service')
                      <div class="invalid-feedback">{{$message}}</div>
                    @enderror
                </div>
                <div class="mb-3">
                    <label for="Room No" class="form-label">Room</label>
                    <select class="form-control fw-semibold @error('form.room') is-invalid @enderror" wire:model='form.room'>
                      <option value="">Choose Room</option>
                      @foreach ($rooms as $bookroom)
                           <option value="{{$bookroom->room_id}}">{{$bookroom->room->name}}</option>
                       @endforeach
                    </select>
                    @error('form.room')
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
                    <label class="form-label">Total</label>
                    <input type="text" class="form-control " readonly value="{{$price}}">
                </div>
                
                <div class="modal-footer">
                <button type="submit" class="btn btn-primary" wire:loading.remove>
                    Request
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
   

    window.addEventListener('closeServiceModal', event => {
      $("#request").modal('hide');
    })
    window.addEventListener('openServiceModal', event => {
      $("#request").modal('show');
    })
</script>