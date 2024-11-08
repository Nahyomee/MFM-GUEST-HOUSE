<x-guest-layout>

<x-slot:title>
Rooms
</x-slot>
<div class="page-title" style="background-image: url({{asset('front/assets/images/background/page-title-5.jpg')}});">
    <div class="auto-container">
        <h1>Rooms </h1>
    </div>
</div>
<div class="bredcrumb-wrap">
    <div class="auto-container">
        <ul class="bredcrumb-list">
            <li><a href="{{route('index')}}" wire:navigate>Home</a></li>
            <li>Rooms </li>
        </ul>
    </div>
</div>

<!-- Room -->
<section class="section-padding">
    <div class="auto-container">
          <livewire:rooms>
         
    </div>
</section>

<div class="hotel-booking-form-1 alt2 p-0 theme-bg">
    <div class="p_absolute l_0 b_0 r_0 t_0" style="background: url({{asset('front/assets/images/shape/pattern-4.png')}}) no-repeat center bottom"></div>
    <livewire:rooms.availability-search>
   
    
</div>


<section class="section-padding gray-bg">
    <div class="auto-container">
        <div class="row">
            <div class="col-lg-4">
                <div class="section_heading mb_20">
                    <span class="section_heading_title_small">Testimonials</span>
                    <h2 class="section_heading_title_big">What <br/> our guests are <br/>saying about us?</h2>
                </div>
                <div class="slider-nav-style-2 testimonial-1-nav">
                    <div class="slider-control slider-button-prev hvr-zoom-1 hvr-zoom-1-primary"><span><i class="icon-3"></i></span></div>
                    <div class="slider-control slider-button-next hvr-zoom-1 hvr-zoom-1-primary"><span><i class="icon-2"></i></span> </div>
                </div>
            </div>
            <div class="col-lg-8">
                <div class="testimonial-1-block-wrap">
                    <div class="testimonial-1-shape-1"><img src="{{asset('front/assets/images/shape/pattern-1.png')}}" alt=""></div>
                    <div class="swiper-container two-item-carousel">
                        <div class="swiper-wrapper">
                            <!-- Slide Item -->
                            <div class="swiper-slide">
                                <div class="testimonial-1-block">
                                    <div class="testimonial-1-quote-icon"><i class="icon-18"></i></div>
                                    <p class="testimonial-1-review-desc">“I couldn’t have asked for a better experience. The rooms were cozy and clean, and the quiet surroundings made it the perfect place to reflect and unwind.”</p>
                                    <h4 class="testimonial-1-name">Femi Balogun</h4>
                                    <div class="testimonial-1-author-thumb">
                                        <img src="{{asset('front/assets/images/resource/1.png')}}" alt="">
                                    </div>
                                </div>
                            </div>
                            <!-- Slide Item -->
                            <div class="swiper-slide">
                                <div class="testimonial-1-block">
                                    <div class="testimonial-1-quote-icon"><i class="icon-18"></i></div>
                                    <p class="testimonial-1-review-desc">“I was pleasantly surprised by how much I loved my stay here. The guest house is simple but comfortable, and the staff really go above and beyond to make you feel welcome.”</p>
                                    <h4 class="testimonial-1-name">Sarah Johnson</h4>
                                    <div class="testimonial-1-author-thumb">
                                        <img src="{{asset('front/assets/images/resource/2.png')}}" alt="">
                                    </div>
                                </div>
                            </div>
                            <!-- Slide Item -->
                            <div class="swiper-slide">
                                <div class="testimonial-1-block">
                                    <div class="testimonial-1-quote-icon"><i class="icon-18"></i></div>
                                    <p class="testimonial-1-review-desc">“I attended a church event and stayed at the guest house for two nights. The rooms were lovely, and I enjoyed the peaceful gardens.”</p>
                                    <h4 class="testimonial-1-name">Linda Orji</h4>
                                    <div class="testimonial-1-author-thumb">
                                        <img src="{{asset('front/assets/images/resource/3.png')}}" alt="">
                                    </div>
                                </div>
                            </div>
                        </div>                            
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

</x-guest-layout>