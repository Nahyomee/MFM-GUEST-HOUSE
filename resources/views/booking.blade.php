<x-guest-layout>

<x-slot:title>
    Booking
</x-slot>
    
    
<div class="page-title" style="background-image: url({{asset('front/assets/images/background/page-title-6.jpg')}});">
    <div class="auto-container">
        <h1>Booking</h1>
    </div>
</div>
<div class="bredcrumb-wrap">
    <div class="auto-container">
        <ul class="bredcrumb-list">
            <li><a href="{{route('index')}}" wire:navigate>Home</a></li>
            <li><a href="{{route('index')}}" wire:navigate>Room</a></li>
            <li>Booking</li>
        </ul>
    </div>
</div>
    
<section class="section-padding">
    <div class="auto-container">
        <div class="row">                
            <div class="row no-gutters">
                <livewire:booking>
            </div>
        </div>
    </div>
</section>
</x-guest-layout>