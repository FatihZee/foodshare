<?php

namespace Tests\Browser;

use Illuminate\Foundation\Testing\DatabaseMigrations;
use Laravel\Dusk\Browser;
use Tests\DuskTestCase;

class LoginTest extends DuskTestCase
{
    use LoginAsDonatur;
    public function testBasicExample(): void
    {
        $this->browse(function (Browser $browser) {
            $this->loginAsDonatur();
        });
    }
}
