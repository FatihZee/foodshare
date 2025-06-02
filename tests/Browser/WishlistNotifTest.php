<?php

namespace Tests\Browser;

use Laravel\Dusk\Browser;
use Tests\DuskTestCase;

class WishlistNotifTest extends DuskTestCase
{
    public function test_user_can_add_donation_from_dashboard()
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/login')
                ->waitFor('input[name=phone]', 5)
                ->type('input[name=phone]', '6281338089937')
                ->type('input[name=password]', 'agung123')
                ->press('Sign in')
                ->pause(1000)
                ->assertPathIs('/donatur/dashboard');

            $browser->clickLink('Donasi')
                ->pause(1000)
                ->assertPathIs('/donasi');

            $browser->click('a.btn.btn-primary')
                ->pause(1000)
                ->assertPathIs('/donasi/create');

            $browser->type('donor_name', 'Donatur Test')
                ->select('category_id', '1')
                ->type('food_name', 'Nasi Kotak')
                ->type('quantity', '10')
                ->type('location', 'Jl. Test Lokasi No.1')
                ->type('maps', 'https://maps.google.com/?q=-6.200000,106.816666')
                ->press('Tambah Data Donasi')
                ->pause(1500)
                ->screenshot('donasi-berhasil-ditambah');
        });
    }
}