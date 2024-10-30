<x-guest-layout>

<x-slot:title>
About us
</x-slot>

<div class="page-title" style="background-image: url({{asset('front/assets/images/background/page-title.jpg')}});">
    <div class="auto-container">
        <h1>About Us</h1>
    </div>
</div>
<div class="bredcrumb-wrap">
    <div class="auto-container">
        <ul class="bredcrumb-list">
            <li><a href="{{route('index')}}" wire:navigate>Home</a></li>
            <li>About Us</li>
        </ul>
    </div>
</div>

<!-- About Two -->
<section class="section-padding">
    <div class="auto-container">
        <div class="row align-items-center">                
            <div class="col-lg-12">
                <div class="section_heading mb_20">
                    <span class="section_heading_title_small">About </span>
                    <h2 class="section_heading_title_big">MFM Guest House</h2>
                </div>
                <p class="aboout-1-desc mb_30">MFM Guest House is a haven of peace and hospitality, offering guests a restful and spiritually uplifting environment, Situated within the heart of our church grounds. 
                    We provide comfortable accommodations in a setting that encourages reflection and renewal. With easy access to church services, prayer spaces, and beautiful surrounding, it is more than just a place to stay—it's a place to connect, rejuvenate, 
                    and find peace. Whether you're here for a weekend retreat or an extended visit, we invite you to experience the harmony and warmth that makes MFM Guest House a true 
                    sanctuary.
                </p>
            </div>
            
        </div>
    </div>
</section>



<section class="section-padding gray-bg">
        <div class="auto-container">
            <div class="team-1-wrapper">
                <div class="section_heading text-center mb_50">
                    <h2 class="section_heading_title_big mb_20">Our Best Amenities</h2>
                    <p>For your convenience</p>
                </div>
                <div class="row">
                    <div class="col_xl_five col-lg-3 col-md-6">
                        <div class="icon_box-1">
                            <div class="icon_box-1-icon"><i class="icon-8"></i></div>
                            <p class="fw_500">Fast wifi</p>
                        </div>
                    </div>
                    <div class="col_xl_five col-lg-3 col-md-6">
                        <div class="icon_box-1">
                            <div class="icon_box-1-icon"><i class="icon-9"></i></div>
                            <p class="fw_500">Room Service</p>
                        </div>
                    </div>
                   
                    <div class="col_xl_five col-lg-3 col-md-6">
                        <div class="icon_box-1">
                            <div class="icon_box-1-icon"><i class="icon-11"></i></div>
                            <p class="fw_500">Parking Space​</p>
                        </div>
                    </div>

                    <div class="col_xl_five col-lg-3 col-md-6">
                        <div class="icon_box-1">
                            <div class="icon_box-1-icon"><i class="icon-13"></i></div>
                            <p class="fw_500">Laundry service</p>
                        </div>
                    </div>
                                  
                    <div class="col_xl_five col-lg-3 col-md-6">
                        <div class="icon_box-1">
                            <div class="icon_box-1-icon"><i class="icon-16"></i></div>
                            <p class="fw_500">Meeting Room</p>
                        </div>
                    </div>
                  
                </div>
            </div>
        </div>
    </section>


    <section class="section-padding">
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