<?php

namespace Tests\Browser;

use Illuminate\Foundation\Testing\DatabaseMigrations;
use Laravel\Dusk\Browser;
use Tests\DuskTestCase;

class TestLogin extends DuskTestCase
{
    public function testBasicExample(): void
    {
        $this->browse(function (Browser $browser) {
           $browser->visit('/login')
                    ->type('@phone', '081234567890')
                    ->type('@password', '12345')
                    ->press('Sign in')
                    ->assertPathIs('/login'); 
        });
    }
}