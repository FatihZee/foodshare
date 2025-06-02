<?php

namespace Tests\Browser;

use Laravel\Dusk\Browser;
use Tests\DuskTestCase;

class GuestClaimTest extends DuskTestCase
{
    public function test_guest_can_claim_food()
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/')
                ->pause(3000)
                ->resize(1920, 1080);

            if ($browser->element('#donasi .card')) {
                $browser->scrollTo('#donasi')->pause(1000);

                $guestButtons = $browser->elements('.btn-warning.btn-block');

                if (count($guestButtons) > 0) {
                    $href = $guestButtons[0]->getAttribute('href');
                    echo "Button href: " . $href . "\n";

                    $browser->click('.btn-warning.btn-block')->pause(3000);

                    $currentUrl = $browser->driver->getCurrentURL();
                    echo "Current URL after click: " . $currentUrl . "\n";

                    if (strpos($currentUrl, '/claim/guest/') !== false) {
                        $browser->assertPathBeginsWith('/claim/guest')
                            ->assertSee('Form Klaim Makanan')
                            ->press('Klaim Sekarang')
                            ->pause(2000)
                            ->screenshot('guest-claim-success');
                    } else {
                        $browser->visit($href)
                            ->pause(2000)
                            ->assertSee('Form Klaim Makanan')
                            ->press('Klaim Sekarang')
                            ->pause(2000)
                            ->screenshot('guest-claim-manual');
                    }
                } else {
                    $this->fail('No guest claim buttons found on the page');
                }
            } else {
                $this->fail('No donation cards found. Please seed some donation data first.');
            }
        });
    }
}