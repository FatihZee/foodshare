<?php

namespace Tests\Browser;

use Laravel\Dusk\Browser;
use Tests\DuskTestCase;

class ClaimFailTest extends DuskTestCase
{
    public function test_user_cannot_claim_food_that_was_already_claimed()
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/login')
                ->waitFor('input[name=phone]', 5)
                ->type('input[name=phone]', '6285713309551')
                ->type('input[name=password]', 'fatih123')
                ->press('Sign in')
                ->pause(1000)
                ->assertPathIs('/user')
                ->assertSee('Makanan Tersedia');

            $browser->assertSee('Sudah Diklaim')
                    ->assertDontSee('Klaim Makanan')
                    ->screenshot('klaim-gagal-karena-sudah-diklaim');
        });
    }
}