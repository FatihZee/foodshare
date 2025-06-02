<?php

namespace Tests\Browser;

use Laravel\Dusk\Browser;
use Tests\DuskTestCase;

class TestEditProfileUserFail extends DuskTestCase
{
    public function test_user_cannot_edit_profile_with_invalid_data()
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/login')
                    ->type('phone', '62781887188')
                    ->type('password', '11111111')
                    ->press('Sign in')
                    ->assertPathIs('/user')
                    ->pause(1000)
                    ->assertSee('mama')
                    ->click('#userDropdown')
                    ->pause(1000) // Tunggu dropdown muncul
                    ->screenshot('log-success')
                    ->assertSee('Edit Profile')
                    ->clickLink('Edit Profile')
                    ->screenshot('edit-profile-page')
                    ->type('name', 'agung') 
                    ->type('email', 'agung@gmail.com') 
                    ->type('phone', '82772878278272') 
                    ->type(field: 'Password lama (opsional)', value: '') 
                    ->type('Password Baru (opsional)', '')
                    ->type('Konfirmasi Password Baru', '') 
                    ->press('Simpan')
                    ->pause(2000)
                    ->assertPathIs('/profile/edit')
                    ->screenshot('fail-profile-page');
        });
    }
}
