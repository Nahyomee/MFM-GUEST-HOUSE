<x-guest-layout>

    <x-slot:title>
    {{$room->name}}
    </x-slot>
 
    <div class="page-title" style="background-image: url({{asset('front/assets/images/background/page-title-5.jpg')}});">
        <div class="auto-container">
            <h1>{{ucwords($room->name)}}</h1>
        </div>
    </div>
    <div class="bredcrumb-wrap">
        <div class="auto-container">
            <ul class="bredcrumb-list">
                <li><a href="{{route('index')}}">Home</a></li>
                <li>{{ucwords($room->name)}}</li>
            </ul>
        </div>
    </div>

    <section class="section-padding">
        <div class="auto-container">
            <div class="row">                
                <div class="col-lg-8 pe-lg-35">
                    <div class="single-post">                        
                        <h2 class="mb_40">{{ucwords($room->name)}}</h2>
                        <p class="mb_20">{{$room->description}} </p>
                        <div class="mb_60"><img src="{{asset('storage/rooms/'.$room->images()->first()?->image)}}" alt=""></div>
                        <h3 class="fs_40 mb_30">Amenities</h3>
                        <p class="mb_20">{{$room->facility}} </p>
                       
                      
                        <h3 class="fs_40 mb_30">Cancellation</h3>
                        <p class="mb_70">Est felis tempus nec vitae orci sodales Metus, velit nec at diam in sed. Massa dui ipsum ornare sagittis dolor sagittis amet odio est. Sit semper et velit fusce.</p>
                        
                    </div>
                </div>
                <div class="col-lg-4">
                    <livewire:reservation :room="$room" />
                </div>
            </div>
        </div>
    </section>
    
    </x-guest-layout>