<?php

namespace Tests\Browser;

use Laravel\Dusk\Browser;
use Tests\DuskTestCase;

class TestEditProfile extends DuskTestCase
{
    public function test_user_can_edit_profile()
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/login')
                    ->type('phone', '123456789011')
                    ->type('password', '12345')
                    ->press('Sign in')
                    ->screenshot('login-success')
                    ->assertPathIs('/admin/dashboard')
                    ->assertSee('Admin')
                    ->click('#userDropdown')
                    ->pause(1000) // Tunggu dropdown muncul
                    ->screenshot('log-success')
                    ->assertSee('Edit Profile')
                    ->clickLink('Edit Profile')
                    ->screenshot('edit-profile-page')
                    ->type('name', 'User Baru')
                    ->type('email', 'userbaru@gmail.com')
                    ->type('phone', '6281234567890')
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
