<ul class="list-group list-group-flush">
    @foreach($reviews as $review)

    <li class="list-group-item d-flex align-items-center">
      <div class="ms-3">
        <h6 class="mb-0 fw-semibold">{{$review->user->name}}</h6>
        <span class="fs-3">{{$review->description}}</span>
    </div>
    <div class="ms-auto mt-3">
        <span class="fs-2 fw-bold">{{$review->room->name}}</span>
    </div>
      
    </li>
    @endforeach
    <a href="{{route('admin.reviews')}}" wire:navigate class="btn btn-primary">View All</a>
</ul>