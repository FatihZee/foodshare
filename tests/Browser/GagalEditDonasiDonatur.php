<?php

namespace Tests\Browser;

use Illuminate\Foundation\Testing\DatabaseMigrations;
use Laravel\Dusk\Browser;
use Tests\DuskTestCase;

class GagalEditDonasiDonatur extends DuskTestCase
{
    use LoginAsAdmin;
    public function testBasicExample(): void
    {
        $this->browse(function (Browser $browser) {
            $this->loginAsAdmin();
            $browser->assertSee('Donasi')
                    ->clickLink('Donasi')
                    ->assertPathIs('/donasi')
                    ->assertSee('Data Donasi')
                    ->clickLink('View')
                    ->assertPathIs('/donasi/detail/1')
                    ->assertSee('Hapus')
                    ->assertSee('Edit Data Donasi')
                    ->assertSee('Kembali ke Data Donasi')
                    ->clickLink('Edit Data Donasi')
                    ->assertPathIs('/donasi/edit/1')
                    ->assertSee('Update Data Donasi')
                    ->type('#donor_name', '')
                    ->select('category_id', 0)
                    ->type('#food_name', '')
                    ->type('#quantity', 0)
                    ->type('#location', '')
                    ->type('#maps', '')
                    ->press('Edit Data Donasi')
                    ->assertPathIs('/donasi/detail/1');
        });
    }
}
