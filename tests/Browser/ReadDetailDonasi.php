<?php

namespace Tests\Browser;

use Illuminate\Foundation\Testing\DatabaseMigrations;
use Laravel\Dusk\Browser;
use Tests\DuskTestCase;

class ReadDetailDonasi extends DuskTestCase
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
                    ->assertSee('Kembali ke Data Donasi');
        });
    }
}
