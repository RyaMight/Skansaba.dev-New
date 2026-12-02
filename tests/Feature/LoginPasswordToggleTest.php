<?php

use App\Livewire\Auth\Login;
use Livewire\Livewire;

it('shows eye-slash icon when password is hidden and eye icon when password is visible', function () {
    $eyePath = 'M15 12a3 3 0 11-6 0 3 3 0 016 0z';
    $eyeSlashPath = 'M13.875 18.825A10.05 10.05 0 0112 19';

    Livewire::test(Login::class)
        ->assertSet('showPassword', false)
        ->assertSeeHtml('type="password"')
        ->assertSeeHtml($eyeSlashPath)
        ->assertDontSeeHtml($eyePath)
        ->call('togglePassword')
        ->assertSet('showPassword', true)
        ->assertSeeHtml('type="text"')
        ->assertSeeHtml($eyePath)
        ->assertDontSeeHtml($eyeSlashPath);
});
