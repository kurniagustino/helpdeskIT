<?php

namespace Tests\Browser;

use App\Models\User;
use Laravel\Dusk\Browser;
use Tests\DuskTestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;

class UserManagementTest extends DuskTestCase
{
    use RefreshDatabase;

    /**
     * Test full user management flow: login, list users, create a new user, verify it appears.
     */
    public function testUserManagementFlow(): void
    {
        // Create an admin user for login
        $admin = User::factory()->create([
            'email' => 'admin@example.com',
            'password' => bcrypt('password'),
        ]);

        $this->browse(function (Browser $browser) use ($admin) {
            // ---- Login ----
            $browser->visit('/admin/login')
                ->type('email', $admin->email)
                ->type('password', 'password')
                ->press('Sign in')
                ->assertPathIs('/admin');

            // ---- Navigate to Users page ----
            $browser->clickLink('Users')
                ->assertPathIs('/admin/users');

            // ---- Verify users table loads ----
            $browser->assertSee($admin->email);

            // ---- Create a new user ----
            $browser->click('@new-user') // Filament adds a data-test attribute for the button
                ->whenAvailable('input[name="name"]', function ($modal) {
                    $modal->type('name', 'Test Agent')
                         ->type('email', 'agent@test.com')
                         ->type('password', 'password123')
                         ->type('password_confirmation', 'password123')
                         ->press('Create');
                })
                ->waitForText('Test Agent')
                ->assertSee('Test Agent');
        });
    }
}
