<?php

namespace Tests\Feature;

use App\Filament\Resources\Users\UserResource;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use Livewire\Livewire;

class UserResourceTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_resource_form_can_be_rendered()
    {
        $user = User::factory()->create();

        Livewire::test(UserResource::class)
            ->assertSuccessful();
    }
}
