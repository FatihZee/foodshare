<?php

namespace Tests\Browser;

use Laravel\Dusk\Browser;
use Tests\DuskTestCase;

class TestEditProfileDonaturFail extends DuskTestCase
{
    public function test_user_can_edit_profile()
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/login')
                    ->type('phone', '6281234567222')
                    ->type('password', '11111111')
                    ->press('Sign in')
                    ->screenshot('login-success')
                    ->assertPathIs('/donatur/dashboard')
                    ->assertSee('User Baru2')
                    ->click('#userDropdown')
                    ->pause(1000) // Tunggu dropdown muncul
                    ->screenshot('log-success')
                    ->assertSee('Edit Profile')
                    ->clickLink('Edit Profile')
                    ->screenshot('edit-profile-page')
                    ->type('name', 'User Baru2')
                    ->type('email', 'UserBaru2@gmail.com')
                    ->type('phone', '11111111111111111111')
                    ->press('Simpan')
                    ->pause(2000)
                    ->assertPathIs('/profile/edit')
                    ->screenshot('profile-edited');
                     
        });
    }
}
