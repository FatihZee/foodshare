<?php

namespace Tests\Browser;

use Illuminate\Foundation\Testing\DatabaseMigrations;
use Laravel\Dusk\Browser;
use Tests\DuskTestCase;

class ReadArticleByPenerima extends DuskTestCase
{
    /**
     * A Dusk test example.
     */
    public function testExample(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/login')
                ->type('#phone', '081234567890')     
                    ->type('#password', '12345678')
                    ->press('Sign in')
                    ->pause(1000)
                    ->screenshot('login-success') 
                    ->assertPathIs('/user')
                    ->clickLink('Artikel')
                    ->assertPathIs('/article')
                    ->waitForText('Lezatnya Makanan Tradisional Indonesia yang Mendunia - Edit Version 2')              
                    ->pause(1000)                 
                    ->clickLink('Lezatnya Makanan Tradisional Indonesia yang Mendunia - Edit Version 2')
                    ->assertPathIs('/articles/11');               
        });
    }
}
