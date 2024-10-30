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
    <div class="auto-container">
        <div class="hotel-booking-form-1-wrap">
            <h2 class="color_light mb_40">Make Reservation</h2>
            <form class="hotel-booking-form-1-form flex-grow-1 d-flex">
                <div class="form-group">
                    <p class="hotel-booking-form-1-label">Check - in:</p>
                    <input placeholder="17 Sep, 2022" class="" type="text" name="form-name" id="nd_booking_archive_form_date_range_from" value="">
                </div>
                <div class="form-group">        
                    <p class="hotel-booking-form-1-label">Check - Out:</p>
                    <input placeholder="21 Sep, 2022" class="" type="text" name="form-name" id="nd_booking_archive_form_date_range_to" value="">                            
                </div>
                <div class="form-group">
                    <p class="hotel-booking-form-1-label">Gender:</p>
                    <select>
                        <option data-display="Male">Male</option>
                        <option value="Female">Female</option>
                    </select>
                </div>
                <div class="form-group">
                    <p class="hotel-booking-form-1-label">Adults:</p>
                    <select>
                        <option data-display="2 Adults">2 Adults</option>
                        <option value="1 Adult">1 Adult</option>
                        <option value="3 Adults">3 Adults</option>
                        <option value="4 Adults">4 Adults</option>
                        <option value="5 Adults">5 Adults</option>
                    </select>
                </div>
                <div class="form-group">
                    <p class="hotel-booking-form-1-label">Child:</p>
                    <select>
                        <option data-display="1 Children">1 Children</option>
                        <option value="0 Children">0 Children</option>
                        <option value="2 Childrens">2 Childrens</option>
                        <option value="3 Childrens">3 Childrens</option>
                        <option value="4 Childrens">4 Childrens</option>
                        <option value="5 Childrens">5 Childrens</option>
                    </select>
                </div>
                <div class="form-group text-md-end">
                    <button type="submit" class="btn-1 btn-large btn-light">Check Availability<span></span></button>
                </div>
            </form>
        </div>
    </div>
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