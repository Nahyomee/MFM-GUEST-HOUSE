<div class="row">
@foreach ($rooms as $room)
    
<div class="col-lg-4 col-md-6">
    <div class="room-1-block wow fadeInUp" data-wow-delay=".2s" data-wow-duration=".8s">
        <div class="room-1-image hvr-img-zoom-1">
            <img src="{{asset('storage/rooms/'.$room->images()->first()?->image)}}" alt="">
        </div>
        <div class="room-1-content">
            <p class="room-1-meta-info">Start from <span class="theme-color">₦{{number_format($room->price, 2)}}</span>/night</p>
          {{--   <div class="room-1-rating">
                <i class="icon-6"></i>
                <i class="icon-6"></i>
                <i class="icon-6"></i>
                <i class="icon-6"></i>
                <i class="icon-7"></i>
            </div> --}}
            <h4 class="room-1-title mb_20"><a href="{{route('room', ['room' => $room])}}">{{$room->name}}</a></h4>
            <div class="link-btn"><a href="{{route('room', ['room' => $room])}}" class="btn-1 btn-alt">Book Now <span></span></a></div>
        </div>
    </div>
</div>
@endforeach
{{$rooms->links()}}
</div>