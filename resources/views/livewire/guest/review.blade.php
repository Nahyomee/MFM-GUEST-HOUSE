<div class="body-wrapper">
    <div class="container-fluid">

    <div class="position-relative overflow-hidden">
        <div class="py-3">
          <div class="row align-items-center">
            <div class="col-9">
              <h4 class="fw-semibold mb-8">Reviews</h4>
              <nav aria-label="breadcrumb" class="mb-3">
                <ol class="breadcrumb bg-primary-subtle px-3 py-2 rounded">
                  <li class="breadcrumb-item">
                    <a href="{{route('dashboard')}}" wire:navigate class="text-primary d-flex align-items-center">
                      Dashboard
                    </a>
                  </li>
                  <li class="breadcrumb-item active text-dark " aria-current="page">
                    Reviews
                  </li>
                </ol>
              </nav>
            </div>
          </div>
        </div>
    </div>
    

    <div class="card ">
      <div class="card-body">
        <livewire:tables.guest.review-table theme="bootstrap-4" user="{{auth()->user()->id}}">
      </div>
    </div>
  </div>

  <div wire:ignore.self class="modal fade" id="review" tabindex="-1" aria-labelledby="reviewModal">
    <div class="modal-dialog" role="document">
    <div class="modal-content">
        <div class="modal-header d-flex align-items-center">
        <h4 class="modal-title" id="reviewModal">
            Edit Review</h4>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
        <form wire:submit='updateReview' class="mt-3 form-horizontal">
            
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
                <label class="form-label">Title</label>
                <input type="text" wire:model='form.title' class="form-control @error('form.title') is-invalid @enderror">
                
                @error('form.title')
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
   

    window.addEventListener('closeReviewModal', event => {
      $("#review").modal('hide');
    })
    window.addEventListener('openReviewModal', event => {
      $("#review").modal('show');
    })
</script>