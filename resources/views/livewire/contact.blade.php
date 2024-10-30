<div class="form-alt form-alt3 with-shadow">
    <form wire:submit='send'>
        <div class="row">
            <div class="form-group col-md-12">
                <input type="text" wire:model='name' name="form_name" value="" placeholder="Your Name" required="">
                @error('name')
                    <span class="text-danger">{{$message}}</span>
                @enderror
            </div>
            
            <div class="form-group col-md-12">
                <input type="text" wire:model='email' name="email" value="" placeholder="Your Email" required="">
                @error('email')
                    <span class="text-danger">{{$message}}</span>
                @enderror
            </div>
            
            <div class="form-group col-md-12">
                <input type="text" wire:model='subject' name="form_subject" value="" placeholder="Subject" required="">
                @error('subject')
                    <span class="text-danger">{{$message}}</span>
                @enderror
            </div>
            
            <div class="form-group col-md-12">
                <textarea wire:model='inquiry' name="form_message" placeholder="Inquiry"></textarea>
                @error('inquiry')
                <span class="text-danger">{{$message}}</span>
            @enderror
            </div>
            <div style="margin-top: 10px;" id="captcha" class="mt-4" wire:ignore></div>
            @error('recaptcha')
                <small class="text-danger">{{$message}}</small>
            @enderror   
            <div class="form-group col-md-12">
                <input id="form_botcheck" name="form_botcheck" class="form-control" type="hidden" value="">
                <button class="btn-1" type="submit" wire:loading.remove wire:target='send'>Submit Now <i class="fal fa-paper-plane"></i><span></span></button>
                <button style="display: none" type="button" class="btn-1" disabled wire:loading wire:target='send'>Sending... <span> <i
                          class="fa-solid fa-spinner fa-spin-pulse"></i></span></button>
            </div>
        </div>
    </form>
</div>

<script>
    var  handle = function(e) {
        widget = grecaptcha.render('captcha', {
            'sitekey': '6Lfo4nAqAAAAADLGPNQJ1I9N_xM0Ujt4M0_xp6Fc',
            'theme': 'light', // you could switch between dark and light mode.
            'callback': verify
        });
        console.log('hi')

    }
    var verify = function (response) {
        @this.set('recaptcha', response)
    }
</script>