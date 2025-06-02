<?php

namespace Tests\Browser;

use Illuminate\Foundation\Testing\DatabaseMigrations;
use Laravel\Dusk\Browser;
use Tests\DuskTestCase;

class ReadArticleByAdmin extends DuskTestCase
{
    /**
     * A Dusk test example.
     */
    public function testExample(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/login')
                ->type('#phone', '081374335944')     
                    ->type('#password', '12345678')
                    ->press('Sign in')
                    ->pause(1000)
                    ->screenshot('login-success') 
                    ->assertPathIs('/admin/dashboard')
                    ->clickLink('Artikel')
                    ->assertPathIs('/article/verify')
                    ->waitForText('Lihat')              
                    ->pause(1000)                     
                    ->press('Lihat')
                    ->pause(2000)
                    ->waitForText('Pentingnya Makanan Sehat untuk Kehidupan Sehari-hari') 
                    ->pause(1000)
                    ->press('Tutup')
                    ->assertPathIs('/article/verify');               
                    
        });
    }
}
