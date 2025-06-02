<?php

namespace Tests\Browser;

use Illuminate\Foundation\Testing\DatabaseMigrations;
use Laravel\Dusk\Browser;
use Tests\DuskTestCase;

trait LoginAsAdmin
{
    public function loginAsAdmin(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/login')
                    ->type('#phone', '123456789011')
                    ->type('#password', '12345')
                    ->press('Sign in')
                    ->assertPathIs('/admin/dashboard');
        });
    }
}
