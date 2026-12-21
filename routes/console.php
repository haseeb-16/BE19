<?php

use Illuminate\Support\Facades\Artisan;

Artisan::command('app:welcome', function () {
    $this->info('Welcome to BE19 Employee Validation!');
});
