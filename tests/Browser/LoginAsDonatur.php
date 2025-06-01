<?php

namespace Tests\Browser;

use Illuminate\Foundation\Testing\DatabaseMigrations;
use Laravel\Dusk\Browser;
use Tests\DuskTestCase;

trait LoginAsDonatur
{
    public function loginAsDonatur(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/login')
                    ->type('#phone', '098765432112')
                    ->type('#password', '12345')
                    ->press('Sign in')
                    ->assertPathIs('/donatur/dashboard');
        });
    }
}
