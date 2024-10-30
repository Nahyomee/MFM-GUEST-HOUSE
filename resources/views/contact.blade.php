<x-guest-layout>

<x-slot:title>
Contact us
</x-slot>


<div class="page-title" style="background-image: url({{asset('front/assets/images/background/page-title-6.jpg')}});">
    <div class="auto-container">
        <h1>Contact Us</h1>
    </div>
</div>
<div class="bredcrumb-wrap">
    <div class="auto-container">
        <ul class="bredcrumb-list">
            <li><a href="{{route('index')}}" wire:navigate>Home</a></li>
            <li>Contact Us</li>
        </ul>
    </div>
</div>


<section class="section-padding ">
    <div class="auto-container">  
        <div class="section_heading mb_40">
            <span class="section_heading_title_small">Our location</span>
            <h2 class="section_heading_title_big">Explore Our Office </h2>
        </div>
        <ul class="contact-info-1 d-flex flex-wrap mb_40">
            <li>
                <h4 class="fs_20 mb_10"><i class="icon-27 mr_10 fs_18"></i>Location</h4>
                <p>KM 12 Lagos-Ibadan Expressway, Ibafo, Ogun.</p>
            </li>
            <li>
                <h4 class="fs_20 mb_10"><i class="icon-28 mr_10 fs_18"></i>Phone No</h4>
                <p><a href="tel:+234 903 247 3289">+234 903 247 3289</a></p>
            </li>
            <li>
                <h4 class="fs_20 mb_10"><i class="icon-29 mr_10 fs_15"></i>Email</h4>
                <p><a href="mailto:hi@guesthouse.com">hi@guesthouse.com</a></p>
            </li>
        </ul>
        <div class="row no-gutters">
            <div class="col-lg-5">
                <livewire:contact>
            </div>
            <div class="col-lg-7">
                <div class="map mb_30">
                    <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d55945.16225505631!2d-73.90847969206546!3d40.66490264739892!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x89c24fa5d33f083b%3A0xc80b8f06e177fe62!2sNew%20York%2C%20NY%2C%20USA!5e0!3m2!1sen!2sbd!4v1601263396347!5m2!1sen!2sbd" width="600" height="535" frameborder="0" style="border:0; width: 100%" allowfullscreen="" aria-hidden="false" tabindex="0"></iframe>
                </div>
            </div>
        </div>
    </div>
</section>

@push('scripts')
<script src="https://www.google.com/recaptcha/api.js?onload=handle&render=explicit"></script>
@endpush

</x-guest-layout>