<div class="body-wrapper">
    <div class="container-fluid">

    <div class="position-relative overflow-hidden">
        <div class="py-3">
          <div class="row align-items-center">
            <div class="col-9">
              <h4 class="fw-semibold mb-8">Housekeeping</h4>
              <nav aria-label="breadcrumb" class="mb-3">
                <ol class="breadcrumb bg-primary-subtle px-3 py-2 rounded">
                  <li class="breadcrumb-item">
                    <a href="{{route('admin.dashboard')}}" wire:navigate class="text-primary d-flex align-items-center">
                      Dashboard
                    </a>
                  </li>
                  <li class="breadcrumb-item active text-dark " aria-current="page">
                    Housekeeping
                  </li>
                </ol>
              </nav>
            </div>
          </div>
        </div>
    </div>

    <ul class="nav nav-pills p-3 mb-3 rounded align-items-center card flex-row">
             <li class="nav-item ms-auto">
              <a href="javascript:void(0)" class="btn btn-primary mt-4"  data-bs-toggle="modal" data-bs-target="#task">Add Task</a>
        </li>
    </ul>
    <div class="card ">
      <div class="card-body">
        <livewire:tables.housekeeping-table  theme="bootstrap-4" >
      </div>
    </div>
  </div>


  <div wire:ignore.self class="modal fade" id="task" tabindex="-1" aria-labelledby="task">
    <div class="modal-dialog" role="document">
      <div class="modal-content">
        <div class="modal-header d-flex align-items-center">
          <h4 class="modal-title" id="task">
              Add Task
          </h4>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <form wire:submit='addTask' class="mt-3 form-horizontal">
            <div class="mb-3">
                <label for="Room No" class="form-label">Room</label>
                <select class="form-control fw-semibold @error('form.room') is-invalid @enderror" wire:model='form.room'>
                  <option value="">Choose Room</option>
                  @foreach ($rooms as $bookroom)
                       <option value="{{$bookroom->id}}">{{$bookroom->name}}</option>
                   @endforeach
                </select>
                @error('form.room')
                  <div class="invalid-feedback">{{$message}}</div>
                @enderror
              </div>
              <div class="mb-3">
                <label for="Room No" class="form-label">Assign To</label>
                <select class="form-control fw-semibold @error('form.staff') is-invalid @enderror" wire:model='form.staff'>
                  <option value="">Choose Staff</option>
                  @foreach ($staff as $s)
                       <option value="{{$s->id}}">{{$s->name}}</option>
                   @endforeach
                </select>
                @error('form.staff')
                  <div class="invalid-feedback">{{$message}}</div>
                @enderror
              </div>
            <div class="mb-3">
                <label class="form-label">Task</label>
                <input type="text" placeholder="(Repairs, Cleaning, etc)" class="form-control @error('form.task') is-invalid @enderror" wire:model="form.task" autofocus>
                @error('form.task')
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
                  Add task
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

  <div wire:ignore.self class="modal fade" id="edittask" tabindex="-1" aria-labelledby="edittask">
    <div class="modal-dialog" role="document">
      <div class="modal-content">
        <div class="modal-header d-flex align-items-center">
          <h4 class="modal-title" id="edittask">
              Edit Task
          </h4>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <form wire:submit='updateTask' class="mt-3 form-horizontal">
            <div class="mb-3">
                <label for="Room No" class="form-label">Room</label>
                <select class="form-control fw-semibold @error('form.room') is-invalid @enderror" wire:model='form.room'>
                  <option value="">Choose Room</option>
                  @foreach ($rooms as $bookroom)
                       <option value="{{$bookroom->id}}">{{$bookroom->name}}</option>
                   @endforeach
                </select>
                @error('form.room')
                  <div class="invalid-feedback">{{$message}}</div>
                @enderror
              </div>
              <div class="mb-3">
                <label for="Room No" class="form-label">Assign To</label>
                <select class="form-control fw-semibold @error('form.staff') is-invalid @enderror" wire:model='form.staff'>
                  <option value="">Choose Staff</option>
                  @foreach ($staff as $s)
                       <option value="{{$s->id}}">{{$s->name}}</option>
                   @endforeach
                </select>
                @error('form.staff')
                  <div class="invalid-feedback">{{$message}}</div>
                @enderror
              </div>
            <div class="mb-3">
                <label class="form-label">Task</label>
                <input type="text" placeholder="(Repairs, Cleaning, etc)" class="form-control @error('form.task') is-invalid @enderror" wire:model="form.task" autofocus>
                @error('form.task')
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
                  Update task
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
    window.addEventListener('openEditTaskModal', event => {
      $("#edittask").modal('show');
    })

    window.addEventListener('closeEditTaskModal', event => {
      $("#edittask").modal('hide');
    })

    window.addEventListener('closeAddTaskModal', event => {
      $("#task").modal('hide');
    })
</script>