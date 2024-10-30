<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Support\Facades\Http;

class Recaptcha implements ValidationRule
{
    /**
     * Run the validation rule.
     *
     * @param  \Closure(string, ?string=): \Illuminate\Translation\PotentiallyTranslatedString  $fail
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        try{
            $response = Http::post(
                'https://www.google.com/recaptcha/api/siteverify?secret='.
                env('CAPTCHA_SECRET_KEY').
                '&response='.$value
            );
            $success = $response->json()['success'];
         
            if (! $success) {
                $fail('We think you are a bot, please refresh and try again!');
            } 

        } 
        catch (\Exception $e) { 
            $fail('Recaptcha verification failed');

        } 
    }
}
