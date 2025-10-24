<?php

namespace Tests\Feature\Livewire;

use App\Livewire\GotchaComponent;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class GotchaComponentTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_sets_things_but_not_like_you_might_think()
    {
        $user = User::factory()->create();

        Livewire::test(GotchaComponent::class, ['user' => $user, 'verified' => true])
            ->assertOk()
            ->set('email', fake()->email);
    }
}
