<?php

namespace Tests\Browser;

use Laravel\Dusk\Browser;
use Tests\DuskTestCase;

class TestEditProfileSR extends DuskTestCase
{
    public function test_user_can_edit_profile()
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/login')
                    ->type('phone', '628888888111')
                    ->type('password', '11111111')
                    ->press('Sign in')
                    ->screenshot('login-success')
                    ->assertPathIs('/sr')
                    ->assertSee('SeniorR')
                    ->click('#userDropdown')
                    ->pause(1000) // Tunggu dropdown muncul
                    ->screenshot('log-success')
                    ->assertSee('Edit Profile')
                    ->clickLink('Edit Profile')
                    ->screenshot('edit-profile-page')
                    ->type('name', 'User Baru3')
                    ->type('email', 'userbaru3@gmail.com')
                    ->type('phone', '6281234567211')
                    ->press('Simpan')
                    ->pause(2000)
                    ->assertPathIs('/profile/edit')
                    ->screenshot('profile-edited');
                     
        });
    }
}
