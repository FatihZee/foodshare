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
                    ->type('phone', '6281989819899')
                    ->type('password', 'passwordAnda')
                    ->press('Sign in')
                    ->pause(2000)

                    // Klik avatar pakai JavaScript karena tidak bisa langsung pakai Dusk click()
                    ->script("document.querySelector('.rounded-full').click();");

            $browser->pause(1000)

                    // Klik "Edit Profile" dari dropdown
                    ->clickLink('Edit Profile')
                    ->pause(1000)

                    // Isi form edit
                    ->type('name', 'User Baru')
                    ->type('email', 'userbaru@gmail.com')
                    ->type('phone', '6281234567890')

                    ->press('Simpan')
                    ->pause(2000)

                    // Verifikasi
                    ->visit('/profile/edit')
                    ->assertInputValue('name', 'User Baru')
                    ->assertInputValue('email', 'userbaru@gmail.com')
                    ->assertInputValue('phone', '6281234567890');
        });
    }
}
