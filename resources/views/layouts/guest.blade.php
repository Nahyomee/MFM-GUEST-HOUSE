<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="csrf-token" content="{{ csrf_token() }}"/>
<title>{{is_null($title) ? 'MFM Guest House' : 'MFM Guest House - '.$title }} </title>
<!-- Stylesheets -->
<link href="{{asset('front/assets/css/bootstrap.css')}}" rel="stylesheet">
<link href="{{asset('front/assets/css/style.css')}}" rel="stylesheet">
<!-- Responsive File -->
<link href="{{asset('front/assets/css/responsive.css')}}" rel="stylesheet">
<!-- Color File -->
<link href="{{asset('front/assets/css/color.css')}}" rel="stylesheet">

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin="">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css" integrity="sha512-Kc323vGBEqzTmouAECnVceyQqyqdsSiqLQISBL29aUW4U/M7pSPA/gEUZQqv1cwx4OnYxTxve5UMg5GT6L4JJg==" crossorigin="anonymous" referrerpolicy="no-referrer" />

<link href="../../css2?family=Cormorant:wght@400;500;600;700&family=DM+Sans:wght@400;500;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.css"/>

<link rel="shortcut icon" href="{{asset('front/assets/images/favicon.png')}}" type="image/x-icon">
<link rel="icon" href="{{asset('front/assets/images/favicon.png')}}" type="image/x-icon">
@stack('styles')
@livewireScripts()
@livewireStyles()
<!-- Responsive -->
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=0">
</head>

<body>

<div class="page-wrapper">

 

    <header class="main-header header-style-one">
        <div class="header-upper">
            <div class="auto-container">
                <div class="inner-container d-flex align-items-center justify-content-between">
                    <div class="logo-box">
                        <div class="logo" style="width: 240px;"><a href="{{route('index')}}" wire:navigate><img src="{{asset('front/assets/images/logo.png')}}" alt=""></a></div>
                    </div>
                    <div class="middle-column">
                        <div class="nav-outer">
                            <div class="mobile-nav-toggler"><img src="{{asset('front/assets/images/icons/icon-bar-2.png')}}" alt=""></div>
                            <nav class="main-menu navbar-expand-md navbar-light">
                                <div class="collapse navbar-collapse show clearfix" id="navbarSupportedContent">
                                    <ul class="navigation">
                                        <li><a href="{{route('index')}}" wire:navigate>Home</a></li>  
                                        <li><a href="{{route('about')}}" wire:navigate >About</a></li>  
                                        <li><a href="{{route('rooms')}}" wire:navigate>Rooms</a></li>  
                                        <li><a href="{{route('gallery')}}" wire:navigate>gallery</a></li>  
                                        <li><a href="{{route('contact')}}" wire:navigate>Contact</a></li>
                                    </ul>
                                </div>
                            </nav>
                        </div>
                    </div>
                    <div class="right-column d-flex align-items-center">
                        @auth()
                        <div class="about-1-btn"><a href="{{route('dashboard')}}" wire:navigate class="btn-1">Guest Portal <span></span></a></div>
                        @endauth
                        @guest()
                            
                        <div class="about-1-btn"><a href="{{route('login')}}" wire:navigate class="btn-1">Guest Portal <span></span></a></div>
                        @endguest
                    </div>                      
                </div>
            </div>
        </div>
        <div class="sticky-header">
            <div class="header-upper">
                <div class="auto-container">
                    <div class="inner-container d-flex align-items-center justify-content-between">
                        <!--Logo-->
                        <div class="logo-box">
                            <div class="logo" style="width: 240px;"><a href="index.php"><img src="{{asset('front/assets/images/logo.png')}}" alt=""></a></div>
                        </div>
                        <div class="middle-column">
                            <!--Nav Box-->
                            <div class="nav-outer">
                                <!--Mobile Navigation Toggler-->
                                <div class="mobile-nav-toggler"><img src="{{asset('front/assets/images/icons/icon-bar-2.png')}}" alt=""></div>
    
                                <!-- Main Menu -->
                                <nav class="main-menu navbar-expand-md navbar-light">
                                </nav>
                            </div>
                        </div>
                        <div class="right-column d-flex align-items-center">    
                            @auth()
                                <div class="about-1-btn"><a href="{{route('dashboard')}}" wire:navigate class="btn-1">Guest Portal <span></span></a></div>
                        
                            @endauth
                            @guest()
                                
                            <div class="about-1-btn"><a href="{{route('login')}}" wire:navigate class="btn-1">Guest Portal <span></span></a></div>
                            @endguest                    
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="mobile-menu">
            <div class="menu-backdrop"></div>
            <div class="close-btn"><span class="fal fa-times"></span></div>
            
            <nav class="menu-box">
                <div class="nav-logo"><a href="index.php"><img src="{{asset('front/assets/images/logo-light.png')}}" alt="" title=""></a></div>
                <div class="menu-outer"><!--Here Menu Will Come Automatically Via Javascript / Same Menu as in Header--></div>
				<!--Social Links-->
				<div class="social-links">
					<ul class="clearfix">
						<li><a href="#"><span class="fab fa-twitter"></span></a></li>
						<li><a href="#"><span class="fab fa-facebook-square"></span></a></li>
						<li><a href="#"><span class="fab fa-instagram"></span></a></li>
						<li><a href="#"><span class="fab fa-youtube"></span></a></li>
					</ul>
                </div>
            </nav>
        </div>

        <div class="nav-overlay">
            <div class="cursor"></div>
            <div class="cursor-follower"></div>
        </div>
    </header>

    {{$slot}}
    
    <footer class="main-footer">
        <div class="footer-1-middle">
            <div class="auto-container">
                <div class="row">
                    <div class="col-lg-3 col-md-6">
                        <div class="contact-widget-1 mb_30">
                            <div class="footer-widget-title"><h4>Contact Us</h4></div>
                            <ul class="contact-widget-1-list">
                                <li><span>Add:</span> KM 12 Lagos-Ibadan Expressway, Ibafo, Ogun.</li>
                                <li><span>Email:</span><a href="mailto:hi@guesthouse.com">hi@guesthouse.com</a></li>
                                <li><span>Phone:</span><a href="tel:+234 903 247 3289">+234 903 247 3289</a></li>
                            </ul>
                            <ul class="footer-social-icon d-flex align-items-center">
                                <li><a href="javascript:void(0);"><i class="fab fa-facebook-f"></i></a></li>
                                <li><a href="javascript:void(0);"><i class="fab fa-twitter"></i></a></li>
                                <li><a href="javascript:void(0);"><i class="fab fa-linkedin-in"></i></a></li>
                            </ul>
                        </div>
                    </div>
                    <div class="col-lg-2 col-md-6">
                        <div class="link-widget-1 mb_30">
                            <div class="footer-widget-title"><h4>Quick Links</h4></div>
                            <ul class="link-widget-1-list">
                                <li><a href="{{route('about')}};">About Us</a></li>
                                <li><a href="{{route('rooms')}}">Rooms</a></li>
                                <li><a href="{{route('gallery')}}">Gallery</a></li>
                                <li><a href="{{route('contact')}}">Contact Us</a></li>
                                <li><a href="javascript:void(0);">Terms & Conditions</a></li>
                            </ul>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6">
                        <div class="link-widget-1 mb_30">
                            <div class="footer-widget-title"><h4>Hours</h4></div>
                            <p class="mb_25">Tincidunt neque pretium lectus <br>
                                donec risus.</p>
                            <p>Mon - Fri: 9:00AM - 6:00PM <br> Sat - Sun: 8:00AM - 4:00PM</p>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6">
                        <div class="about-widget-1 mb_30">
                            <div class="footer-widget-title"><h4>Newsletter</h4></div>
                            <div class="about-widget-1-text">
                                <p class="mb_30">Signup for our newsletter <br> now.</p>
                                <div class="footer-newsletter">
                                    <form>
                                        <input type="email" placeholder="Email address">
                                        <button class="btn-1">Subscribe <span></span></button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="footer-bottom">
            <div class="auto-container">    
                <div class="footer-bottom-row">
                    <div class="footer-bottom-text">Copyright <? date('Y')?> by <a href="#">MFM Guest House</a> All Right Reserved.</div>
                </div>
            </div>
        </div>
    </footer>
	
</div>

<!--Scroll to top-->
<div class="scroll-to-top">
    <div>
        <div class="scroll-top-inner">
            <div class="scroll-bar">
                <div class="bar-inner"></div>
            </div>
            <div class="scroll-bar-text">Go To Top</div>
        </div>
    </div>
</div>
<!-- Scroll to top end -->

<script src="{{asset('front/assets/js/jquery.min.js')}}"></script>
<script src="{{asset('front/assets/js/bootstrap.min.js')}}"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
<script src="{{asset('front/assets/js/jquery.fancybox.js')}}"></script>
<script src="{{asset('front/assets/js/isotope.js')}}"></script>
<script src="{{asset('front/assets/js/appear.js')}}"></script>
<script src="{{asset('front/assets/js/wow.js')}}"></script>
<script src="{{asset('front/assets/js/TweenMax.min.js')}}"></script>
<script src="{{asset('front/assets/js/swiper.min.js')}}"></script>
<script src="{{asset('front/assets/js/jquery.ajaxchimp.min.js')}}"></script>
<script src="{{asset('front/assets/js/parallax-scroll.js')}}"></script>
<script src="{{asset('front/assets/js/jquery-ui-1.9.2.custom.min.js')}}"></script>
<script src="{{asset('front/assets/js/booking-form.js')}}"></script>
<script src="{{asset('front/assets/js/odometer.min.js')}}"></script>
<script src="{{asset('front/assets/js/script.js')}}"></script>
@stack('scripts')

</body>
</html>






