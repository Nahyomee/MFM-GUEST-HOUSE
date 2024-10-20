<ul class="list-group list-group-flush">
    @foreach($someServices as $s)

    <li class="list-group-item d-flex align-items-center">
      <i class="fs-4 me-2"></i>
      {{$s->name}}
      <span class="badge bg-light-primary text-muted  ms-auto">₦{{number_format($s->price,2)}}</span>

    </li>
    @endforeach
    <a href="{{route('guest.services')}}" wire:navigate class="btn btn-primary">View All</a>
</ul>