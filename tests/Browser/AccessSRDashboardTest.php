<?php

namespace Tests\Browser;

use Laravel\Dusk\Browser;
use Tests\DuskTestCase;

class AccessSRDashboardTest extends DuskTestCase
{
    public function test_user_can_access_sr_dashboard()
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/login')
                    ->waitFor('input[name=phone]', 5)
                    ->type('input[name=phone]', '6285179815859')
                    ->type('input[name=password]', 'fatih123')
                    ->press('Sign in')
                    ->pause(1000)
                    ->assertPathIs('/sr')
                    ->screenshot('akses-sr-dashboard');
        });
    }
}