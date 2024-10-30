<x-guest-layout>

<x-slot:title>
Index
</x-slot>

<section class="banner-section">
    <div class="swiper-container banner-slider">
        <div class="swiper-wrapper">
            <!-- Slide Item -->
            <div class="swiper-slide" style="background-image: url({{asset('front/assets/images/main-slider/banner-1.jpg')}});">
                <div class="content-outer">
                    <div class="content-box justify-content-center text-center">
                        <div class="inner">
                            <h1>Where Peace <br/>Meets Hospitality</h1>
                            <div class="text">Welcome to MFM French Guest House</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<div class="hotel-booking-form-1 gray-bg">
    <div class="auto-container">
        <div class="hotel-booking-form-1-wrap">
            <form class="hotel-booking-form-1-form flex-grow-1 d-flex align-items-end">
                <div class="form-group">
                    <p class="hotel-booking-form-1-label text-lg-center">Check - in:</p>
                    <input placeholder="17 Sep, 2022" class="" type="text" name="form-name" id="nd_booking_archive_form_date_range_from" value="">
                </div>
                <div class="form-group">        
                    <p class="hotel-booking-form-1-label text-lg-center">Check - Out:</p>
                    <input placeholder="21 Sep, 2022" class="" type="text" name="form-name" id="nd_booking_archive_form_date_range_to" value="">                            
                </div>
                <div class="form-group">
                    <p class="hotel-booking-form-1-label text-lg-center">Gender:</p>
                    <select>
                        <option data-display="Male">Male</option>
                        <option value="Female">Female</option>
                    </select>
                </div>
                <div class="form-group">
                    <p class="hotel-booking-form-1-label text-lg-center">Adults:</p>
                    <select>
                        <option data-display="2 Adults">2 Adults</option>
                        <option value="1 Adult">1 Adult</option>
                        <option value="3 Adults">3 Adults</option>
                        <option value="4 Adults">4 Adults</option>
                        <option value="5 Adults">5 Adults</option>
                    </select>
                </div>
                <div class="form-group">
                    <p class="hotel-booking-form-1-label text-lg-center">Child:</p>
                    <select>
                        <option data-display="1 Children">1 Children</option>
                        <option value="0 Children">0 Children</option>
                        <option value="2 Childrens">2 Childrens</option>
                        <option value="3 Childrens">3 Childrens</option>
                        <option value="4 Childrens">4 Childrens</option>
                        <option value="5 Childrens">5 Childrens</option>
                    </select>
                </div>
                <div class="form-group">
                    <button type="submit" class="btn-1">Check Availability<span></span></button>
                </div>
            </form>
        </div>
    </div>
</div>


<section class="section-padding gray-bg pt-5">
    <div class="container-fluid">
        <div class="section_heading text-center mb_50">
            <span class="section_heading_title_small">MFM GUEST HOUSE</span>
            <h2 class="section_heading_title_big">Rooms & Suites</h2>
        </div>
        <div class="swiper-container four-item-carousel">
            <div class="swiper-wrapper">
               <?php for($i=0; $i<4; $i++){?> 
                <div class="swiper-slide">
                    <div class="room-2-block alt wow fadeInUp" data-wow-delay=".2s" data-wow-duration=".8s" style="background-image: url({{asset('front/assets/images/resource/room-7.jpg')}});">
                        <div class="room-2-content">
                            <h4 class="room-2-title"><a href="room-details.html">Luxury Room</a></h4>
                        </div>
                        <div class="room-2-content2">                                        
                            <div class="room-2-rating">
                                <i class="icon-6"></i>
                                <i class="icon-6"></i>
                                <i class="icon-6"></i>
                                <i class="icon-6"></i>
                                <i class="icon-7"></i>
                            </div>
                            <h4 class="room-2-title"><a href="room-details.html">Luxury Room</a></h4>
                            <p class="room-2-meta-info">Start from <span class="theme-color">$55.0</span>/night</p>
                            <p class="room-2-text mb_20">Mattis cras magna morb punar
                                aliquet in. Risus a arcu eget.</p>
                            <div class="link-btn"><a href="javascript:void(0);" class="btn-1 btn-small">Book Now <span></span></a></div>
                        </div>
                    </div>
                </div>
                <?php } ?>
               
            </div>
        </div>
        <div class="slider-nav-style-2 justify-content-center mt_60">
            <div class="slider-control slider-button-prev"><span><i class="icon-3"></i></span></div>
            <div class="slider-control slider-button-next"><span><i class="icon-2"></i></span> </div>
        </div>
    </div>
</section>


<section class="section-padding gray-bg- pt-0-">
    <div class="auto-container">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <div class="about-1-image-wrap mb_30 p_relative">
                    <div class="about-1-shape-1" data-parallax='{"y": -50}'></div>
                    <div class="about-1-image-1 hvr-img-zoom-1"><img src="{{asset('front/assets/images/abt.png')}}" alt=""></div>
                </div>
            </div>
            <div class="col-lg-6 ps-lg-5">
                <div class="section_heading mb_20">
                    <h2 class="section_heading_title_big">About Us</h2>
                </div>
                <p class="aboout-1-desc mb_30">MFM Guest House is a haven of peace and hospitality, offering guests a restful and spiritually uplifting environment, 
                    Situated within the heart of our church grounds. We provide comfortable accommodations in a setting that encourages reflection and renewal. 
                    With easy access to church services, 
                    prayer spaces, and beautiful surrounding, it is more than just a place to stay—it's a place to connect, rejuvenate, and find peace. 
                    Whether you're here for a weekend retreat or an extended visit, we invite you to experience the harmony and warmth that makes MFM 
                    Guest House a true sanctuary.
                </p>
                <div class="about-1-btn mb_30">
                    <a href="about.php" class="btn-1">Learn More<span></span></a>
                </div>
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


<section class="section-padding p-0- primary-bg">
    <div class="auto-container">
        <div class="project-1-wrapper">
            <div class="swiper-container single-item-carousel">
                <div class="swiper-wrapper">
                    <!-- Slide Item -->
                    <div class="swiper-slide">
                        <div class="project-1-image" style="background-image: url({{asset('front/assets/images/resource/project-1.jpg')}});">
                            <div class="project-1-block">
                                <span class="section_heading_title_small">MFM GUEST HOUSE</span>
                                <h2 class="section_heading_title_big fs_50 mb_20">Rooms & Suites</h2>
                                <p class="mb-0">Lorem ipsum dolor sit amet, consectetur adipiscing elit
                                    Adipiscing integer ultrices suspendisse varius etiam est
                                    tempus nec vitae orci sodales.</p>
                            </div>
                        </div>
                    </div>
                    <!-- Slide Item -->
                    <div class="swiper-slide">
                        <div class="project-1-image" style="background-image: url({{asset('front/assets/images/resource/project-2.jpg')}});">
                            <div class="project-1-block">
                                <span class="section_heading_title_small">MFM GUEST HOUSE</span>
                                <h2 class="section_heading_title_big fs_50 mb_20">Rooms & Suites</h2>
                                <p class="mb-0">Lorem ipsum dolor sit amet, consectetur adipiscing elit
                                    Adipiscing integer ultrices suspendisse varius etiam est
                                    tempus nec vitae orci sodales.</p>
                            </div>
                        </div>
                    </div>
                    <!-- Slide Item -->
                    <div class="swiper-slide">
                        <div class="project-1-image" style="background-image: url({{asset('front/assets/images/resource/project-3.jpg')}});">
                            <div class="project-1-block">
                                <span class="section_heading_title_small">MFM GUEST HOUSE</span>
                                <h2 class="section_heading_title_big fs_50 mb_20">Rooms & Suites</h2>
                                <p class="mb-0">Lorem ipsum dolor sit amet, consectetur adipiscing elit
                                    Adipiscing integer ultrices suspendisse varius etiam est
                                    tempus nec vitae orci sodales.</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="slider-nav-style-1 project-1-nav">
                    <div class="slider-control slider-button-prev hvr-zoom-1 hvr-zoom-1-primary"><span><i class="icon-3"></i></span></div>
                    <div class="slider-control slider-button-next hvr-zoom-1 hvr-zoom-1-primary"><span><i class="icon-2"></i></span> </div>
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