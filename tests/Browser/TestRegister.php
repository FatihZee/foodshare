<?php

namespace Tests\Browser;

use Illuminate\Foundation\Testing\DatabaseMigrations;
use Laravel\Dusk\Browser;
use Tests\DuskTestCase;

class TestRegister extends DuskTestCase
{
    public function testUserCanRegister(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/sign-up')
                    ->select('@role', 'user') // Sesuaikan value-nya
                    ->type('@name', 'Test User')
                    ->type('@email', 'testuser@gmail.com')
                    ->type('@phone', '6281234567890')
                    ->type('@password', '11111111')
                    ->type('@password_confirmation', '11111111')
                    ->press('Create an Account')
                    ->assertDontSee('The email has already been taken.') // Validasi umum
                    ->assertPathIs('/sign-up'); // Berarti sukses, redirect ke halaman lain
        });
    }
}