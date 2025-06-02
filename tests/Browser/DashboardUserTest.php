<?php

namespace Tests\Browser;

use Illuminate\Foundation\Testing\DatabaseMigrations;
use Laravel\Dusk\Browser;
use Tests\DuskTestCase;

class DashboardUserTest extends DuskTestCase
{
    /**
     * A Dusk test example.
     */
    public function testExample(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/login')
                    ->type('#phone', '6283344556677')     
                    ->type('#password', '12345678')
                    ->press('Sign in')
                    ->pause(1000)
                    ->screenshot('login-success') 
                    ->assertPathIs('/user')
                    ->clickLink('Home')
                    ->assertPathIs('/user')
                    ->clickLink('Wishlist')
                    ->assertPathIs('/wishlist')
                    ->pause(1000)
                    ->clickLink('Artikel')
                    ->assertPathIs('/article')
                    ->pause(1000);

        });
    }
}
