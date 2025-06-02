<?php

namespace Tests\Browser;

use Laravel\Dusk\Browser;
use Tests\DuskTestCase;

class TestEditProfileUser extends DuskTestCase
{
    public function test_user_can_edit_profile()
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/login')
                    ->type('phone', '62817187187188')
                    ->type('password', '11111111')
                    ->press('Sign in')
                    ->screenshot('login-success')
                    ->assertPathIs('/user')
                    ->assertSee('User10')
                    ->click('#userDropdown')
                    ->pause(1000) // Tunggu dropdown muncul
                    ->screenshot('log-success')
                    ->assertSee('Edit Profile')
                    ->clickLink('Edit Profile')
                    ->screenshot('edit-profile-page')
                    ->type('name', 'User Baru1')
                    ->type('email', 'userbaru1@gmail.com')
                    ->type('phone', '6281234567891')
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
