<?php

namespace Tests\Browser;

use Illuminate\Foundation\Testing\DatabaseMigrations;
use Laravel\Dusk\Browser;
use Tests\DuskTestCase;

class ReadAllUser extends DuskTestCase
{
    use LoginAsAdmin;
    public function testBasicExample(): void
    {
        $this->browse(function (Browser $browser) {
            $this->loginAsAdmin();
            $browser->assertSee('User')
                    ->clickLink('User')
                    ->assertPathIs('/listUser')
                    ->assertSee('Data User FoodShare')
                    ->clickLink('Lihat List Penerima')
                    ->clickLink('Lihat List Donatur')
                    ->clickLink('Lihat List Senior Resident');
        });
    }
}
