<?php

namespace Tests\Browser;

use Illuminate\Foundation\Testing\DatabaseMigrations;
use Laravel\Dusk\Browser;
use Tests\DuskTestCase;

class FailEditArticlebyPenerima extends DuskTestCase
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
                    ->pause(2000)
                    ->assertPathIs('/article/11/edit')
                    ->type('#content', 'Konten artikel yang telah diedit.')
                    ->screenshot('edit-article-penerima-fail')
                    ->attach('image', storage_path('app/public/articles/test.jpg'))
                    ->press('Update')
                    ->screenshot('edit-article-penerima')
                    ->assertPathIs('/article/usermanage')
                    ->waitForText('Berhasil')
                    ->pause(1000)
                    ->press('Tutup')
                    ->assertPathIs('/article/usermanage');
        });
    }
}
