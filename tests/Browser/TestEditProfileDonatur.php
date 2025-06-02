<?php

namespace Tests\Browser;

use Laravel\Dusk\Browser;
use Tests\DuskTestCase;

class TestEditProfileDonatur extends DuskTestCase
{
    public function test_user_can_edit_profile()
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/login')
                    ->type('phone', '628179179179')
                    ->type('password', '11111111')
                    ->press('Sign in')
                    ->screenshot('login-success')
                    ->assertPathIs('/donatur/dashboard')
                    ->assertSee('Donatur')
                    ->click('#userDropdown')
                    ->pause(1000) // Tunggu dropdown muncul
                    ->screenshot('log-success')
                    ->assertSee('Edit Profile')
                    ->clickLink('Edit Profile')
                    ->screenshot('edit-profile-page')
                    ->type('name', 'User Baru2')
                    ->type('email', 'userbaru2@gmail.com')
                    ->type('phone', '6281234567222')
                    ->press('Simpan')
                    ->pause(2000)
                    ->assertPathIs('/profile/edit')
                    ->screenshot('profile-edited');
                     // Klik avatar pakai Dusk selector


                    // Klik avatar pakai JavaScript karena tidak bisa langsung pakai Dusk click()

            // $browser->pause(1000)

            //         // Klik "Edit Profile" dari dropdown
            //         ->clickLink('Edit Profile')
            //         ->pause(1000)

                    // Isi form edit
                    

            //         // Verifikasi
            //         ->visit('/profile/edit')
            //         ->assertInputValue('name', 'User Baru')
            //         ->assertInputValue('email', 'userbaru@gmail.com')
            //         ->assertInputValue('phone', '6281234567890');
        });
    }
}
