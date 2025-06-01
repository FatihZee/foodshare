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
                    ->assertPathIs('/donasi/detail/1')
                    ->assertSee('Hapus')
                    ->assertSee('Edit Data Donasi')
                    ->assertSee('Kembali ke Data Donasi')
                    ->clickLink('Edit Data Donasi')
                    ->assertPathIs('/donasi/edit/1')
                    ->assertSee('Update Data Donasi');
        });
    }
}
