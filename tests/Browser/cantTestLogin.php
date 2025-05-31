<?php

namespace Tests\Browser;
use Illuminate\Foundation\Testing\DatabaseMigrations;
use Laravel\Dusk\Browser;
use Tests\DuskTestCase;

class cantTestLogin extends DuskTestCase
{
    public function testLoginFailsWithInvalidCredentials(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/login')
                    ->type('@phone', '081111111111') // Nomor tidak terdaftar
                    ->type('@password', 'wrongpassword') // Password salah
                    ->press('Sign in')
                    ->assertPathIs('/user'); // Tetap di halaman login
        });
    }
}


