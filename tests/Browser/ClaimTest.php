<?php

namespace Tests\Browser;

use Laravel\Dusk\Browser;
use Tests\DuskTestCase;

class ClaimTest extends DuskTestCase
{
    public function test_user_can_login_and_claim_food()
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/login')
                    ->waitFor('input[name=phone]', 5)
                    ->type('input[name=phone]', '6285713309551')
                    ->type('input[name=password]', 'fatih123')
                    ->press('Sign in')
                    ->pause(1000)
                    ->assertPathIs('/user')
                    ->assertSee('Makanan Tersedia')
                    ->press('Klaim Makanan')
                    ->pause(1500)
                    ->screenshot('klaim-makanan-berhasil');
        });
    }
}