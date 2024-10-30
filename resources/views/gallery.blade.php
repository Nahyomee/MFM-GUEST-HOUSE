<x-guest-layout>

<x-slot:title>
Gallery
</x-slot>

<div class="page-title" style="background-image: url({{asset('front/assets/images/background/page-title-9.jpg')}});">
    <div class="auto-container">
        <h1>Gallery</h1>
    </div>
</div>
<div class="bredcrumb-wrap">
    <div class="auto-container">
        <ul class="bredcrumb-list">
            <li><a href="{{route('index')}}" wire:navigate>Home</a></li>
            <li>Gallery</li>
        </ul>
    </div>
</div>

<!--gallery-->
<section class="section-padding">
    <div class="auto-container">
        
                     
        <!--Sortable Galery-->
        <div class="sortable-masonry">
            
            <div class="items-container row">
              @for($i=0; $i<14; $i++)   
                <!-- Project Block -->
                <div class="col-lg-4 col-md-6 gallery-block-1 masonry-item all cat-1">
                    <div class="gallery-block-1-inner-box">
                        <div class="gallery-block-1-image">
                            <img src="{{asset('front/assets/images/gallery/gallery-1.jpg')}}" alt="">
                        </div> 
                        <div class="gallery-block-1-overlay">
                            <div class="gallery-block-1-lower-content">
                                <div class="gallery-block-1-link-btn">
                                    <a href="{{asset('front/assets/images/gallery/gallery-1.jpg')}}" class="lightbox-image" data-fancybox="gallery"><span class="icon-24"></span></a>
                                </div>
                            </div>
                        </div>                           
                    </div>
                </div>
              @endfor
            </div>
        </div>
    </div>
</section>

</x-guest-layout>