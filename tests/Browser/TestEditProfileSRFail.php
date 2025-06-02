<?php

namespace Tests\Browser;

use Laravel\Dusk\Browser;
use Tests\DuskTestCase;

class TestEditProfileSRFail extends DuskTestCase
{
    public function test_user_cannot_edit_profile_with_invalid_data()
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/login')
                    ->type('phone', '6281234567211')
                    ->type('password', '11111111')
                    ->press('Sign in')
                    ->assertPathIs('/sr')
                    ->pause(1000)
                    ->assertSee('User Baru3')
                    ->click('#userDropdown')
                    ->pause(1000) // Tunggu dropdown muncul
                    ->screenshot('log-success')
                    ->assertSee('Edit Profile')
                    ->clickLink('Edit Profile')
                    ->screenshot('edit-profile-page')
                    ->type('name', 'agung2') 
                    ->type('email', 'agung2@gmail.com') 
                    ->type('phone', '000000000000000000') 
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
