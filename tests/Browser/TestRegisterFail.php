<?php

namespace Tests\Browser;

use Illuminate\Foundation\Testing\DatabaseMigrations;
use Laravel\Dusk\Browser;
use Tests\DuskTestCase;
use App\Models\User;

class TestRegisterFail extends DuskTestCase
{
    use DatabaseMigrations;

    public function setUp(): void
    {
        parent::setUp();

        // Buat user untuk test email sudah terdaftar
        User::create([
            'name' => ' User',
            'email' => 'Userr@gmail.com',
            'phone' => '6281234567899',
            'password' => bcrypt('salahpass'),
            'role' => 'user',
        ]);
    }

    /** @test */
    public function it_should_fail_when_email_already_taken()
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/sign-up')
                ->select('@role', 'user')
                ->type('@name', 'Duplicate Email')
                ->type('@email', 'existing@example.com') // email sudah terdaftar
                ->type('@phone', '6281234567890')
                ->type('@password', 'password123')
                ->type('@password_confirmation', 'password123')
                ->press('Create an Account')
                ->assertSee('The email has already been taken'); 
        });
    }

    /** @test */
    public function it_should_fail_when_passwords_do_not_match()
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/sign-up')
                ->select('@role', 'user')
                ->type('@name', 'testpasswordgagal')
                ->type('@email', 'testpasswordgagal@gmail.com')
                ->type('@phone', '6281111111111')
                ->type('@password', 'password123')
                ->type('@password_confirmation', 'different123') // password konfirmasi tidak sesuai
                ->press('Create an Account')
                ->assertSee('The password confirmation does not match'); 
    
            });
    }    
    /** @test */
    public function it_should_fail_when_name_is_empty()
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/sign-up')
                ->select('@role', 'user')
                ->type('@name', '') // input nilaikosong
                ->type('@email', 'emptyname@gmail.com')
                ->type('@phone', '6280000000000')
                ->type('@password', 'password123')
                ->type('@password_confirmation', 'password123')
                ->press('Create an Account')
                ->assertSee('The name field is required');
        });
    }
}
