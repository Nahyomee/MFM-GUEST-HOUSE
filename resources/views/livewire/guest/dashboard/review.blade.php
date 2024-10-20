<div wire:ignore.self class="col-lg-8 d-flex align-items-stretch">
    <div class="card w-100 overflow-hidden">
        <div class="card-body">
            <form wire:submit='submitReview'  class="mt-3 form-horizontal">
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
                <button class="btn btn-primary" type="submit">Send</button>
                
            </form>
        </div>
    </div>
</div>
   