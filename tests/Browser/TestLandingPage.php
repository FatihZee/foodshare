<?php

namespace Tests\Browser;

use Laravel\Dusk\Browser;
use Tests\DuskTestCase;

class TestLandingPage extends DuskTestCase
{
    /**
     * Test tampilan landing page FoodShare berhasil muncul dan menampilkan elemen-elemen penting.
     */
    public function testLandingPageBerhasil(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/')
                ->pause(1000)

                // Navigasi atas
                ->assertSeeIn('nav', 'HOME')
                ->assertSeeIn('nav', 'LIST DONASI')
                ->assertSeeIn('nav', 'ARTICLE')
                ->assertSeeIn('nav', text: 'RATING')
                ->assertSeeIn('nav', 'LOGIN')
                ->assertSeeIn('nav', 'SIGN-UP')

                // Hero Section
                ->assertSee('MAKANAN INI TENTANG KEBAIKAN!')
                ->assertSee('Ubah makanan berlebih jadi kebaikan!')
                ->assertSee('CARI MAKANAN')

                // Section Artikel
                ->assertSee('ARTICLE')
            

                // Scroll sampai footer
                ->scrollTo('footer')
                ->pause(500)
                ->screenshot('landingpage-berhasil');


        });
    }
}
