<?php

namespace Tests\Browser;

use Laravel\Dusk\Browser;
use Tests\DuskTestCase;

class GuestClaimLimitTest extends DuskTestCase
{
    public function test_guest_cannot_claim_same_donation_twice()
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/')
                ->pause(2000)
                ->resize(1920, 1080);

            $button = $browser->element('.btn-warning.btn-block');
            $href = $button ? $button->getAttribute('href') : null;

            if ($href) {
                echo "Claim URL: $href\n";

                $browser->visit($href)
                    ->pause(2000);

                $browser->press('Klaim Sekarang')
                    ->pause(3000)
                    ->screenshot('guest-double-claim');

                $browser->assertSee('Anda sudah pernah klaim donasi ini sebagai tamu.');

            } else {
                $this->fail('Tombol klaim guest tidak ditemukan.');
            }
        });
    }
}