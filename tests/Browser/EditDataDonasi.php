<?php

namespace Tests\Browser;

use Illuminate\Foundation\Testing\DatabaseMigrations;
use Laravel\Dusk\Browser;
use Tests\DuskTestCase;

class EditDataDonasi extends DuskTestCase
{
    use LoginAsDonatur;
    public function testBasicExample(): void
    {
        $this->browse(function (Browser $browser) {
            $this->loginAsDonatur();
            $browser->assertSee('Donasi')
                    ->clickLink('Donasi')
                    ->assertPathIs('/donasi')
                    ->assertSee('Data Donasi')
                    ->clickLink('View')
                    ->assertPathIs('/donasi/detail/2')
                    ->assertSee('Hapus')
                    ->assertSee('Edit Data Donasi')
                    ->assertSee('Kembali ke Data Donasi')
                    ->clickLink('Edit Data Donasi')
                    ->assertPathIs('/donasi/edit/2')
                    ->assertSee('Update Data Donasi')
                    ->type('#donor_name', 'Nama Donatur')
                    ->select('category_id', 1)
                    ->type('#food_name', 'Nama Makanan')
                    ->type('#quantity', '10')
                    ->type('#location', 'Lokasi Donasi')
                    ->type('#maps', 'https://maps.app.goo.gl/example')
                    ->press('Edit Data Donasi');
        });
    }
}
