<?php

namespace Tests\Browser;

use Illuminate\Foundation\Testing\DatabaseMigrations;
use Laravel\Dusk\Browser;
use Tests\DuskTestCase;

class FailEditArticleByAdmin extends DuskTestCase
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
                    ->waitForText('Edit')              
                    ->pause(1000)                     
                    ->clickLink('Edit')
                    ->pause(2000)
                    ->assertPathIs('/article/16/edit')
                    ->type('#content', 'Konten artikel yang telah diedit.')
                    ->screeshot('edit-article-failure') // Ambil screenshot sebelum gagal
                    ->attach('image', storage_path('app/public/articles/test.jpg'))
                    ->press('Update')
                    ->assertPathIs('/article/verify')
                    ->waitForText('Berhasil')
                    ->pause(1000)
                    ->press('Tutup')
                    ->assertPathIs('/article/verify');
        });
    }
}
