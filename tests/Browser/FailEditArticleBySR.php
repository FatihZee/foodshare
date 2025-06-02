<?php

namespace Tests\Browser;

use Illuminate\Foundation\Testing\DatabaseMigrations;
use Laravel\Dusk\Browser;
use Tests\DuskTestCase;

class FailEditArticleBySR extends DuskTestCase
{
    /**
     * A Dusk test example.
     */
    public function testExample(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/login')
                ->type('#phone', '625355667788')     
                    ->type('#password', '12345678')
                    ->press('Sign in')
                    ->pause(1000)
                    ->screenshot('login-success') 
                    ->assertPathIs('/sr')
                    ->clickLink('Artikel')
                    ->assertPathIs('/article')
                    ->assertSee('Lihat Daftar Artikel Saya')
                    ->pause(1000)                     
                    ->clickLink('Lihat Daftar Artikel Saya')
                    ->pause(2000)
                    ->assertPathIs('/article/usermanage')             
                    ->pause(1000)  
                    ->assertSee('Manage Your Articles')
                    ->pause(1000)                   
                    ->clickLink('Edit')
                    ->screenshot('edit-article-SR')
                    ->pause(2000)
                    ->assertPathIs('/article/26/edit')
                    ->type('#title', 'Judul Artikel Diedit')
                    ->type('#content', 'Konten artikel yang telah diedit.')
                    ->attach('image', storage_path('app/public/articles/test.jpg'))
                    ->screenshot('edit-article-donatur')
                    ->press('Update')
                    ->assertPathIs('/article/usermanage')
                    ->waitForText('Berhasil')
                    ->pause(1000)
                    ->press('Tutup')
                    ->assertPathIs('/article/usermanage');
        });
    }
}
