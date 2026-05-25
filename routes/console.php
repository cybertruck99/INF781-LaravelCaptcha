<?php

use Illuminate\Support\Facades\Artisan;

Artisan::command('about:captcha-lab', function () {
    $this->info('INF781 Laravel CAPTCHA: reCAPTCHA v2, mews/captcha, honeypot y rate limiting.');
})->purpose('Muestra informacion del laboratorio CAPTCHA');
