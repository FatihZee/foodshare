<?php

namespace Tests\Browser;

use Illuminate\Foundation\Testing\DatabaseMigrations;
use Laravel\Dusk\Browser;
use Tests\DuskTestCase;

class CancelDeleteArticleTest extends DuskTestCase
{
    /**
     * A Dusk test example.
     */
    public function testExample(): void
    {
        $this->browse(function (Browser $browser) {
             try {
                $browser->visit('/login')
                    ->type('#phone', '081374335944')      
                    ->type('#password', '12345678')
                    ->press('Sign in')
                    ->pause(1000)
                    ->screenshot('login-success') 
                    ->assertPathIs('/admin/dashboard')
                    ->clickLink('Artikel')
                    ->assertPathIs('/article/verify')
                    ->waitForText('Hapus')              
                    ->pause(1000)                       
                    ->press('Hapus')
                    ->pause(2000)               
                    ->waitForText('Konfirmasi Hapus Artikel') 
                    ->pause(1000)
                    ->press('Batal')
                    ->assertPathIs('/article/verify');
            } catch (\Exception $e) {
                // Ambil screenshot jika ada error
                $browser->screenshot('cancel-delete-failure');
                throw $e; // tetap lempar error agar test gagal
            }        });
    }
}
