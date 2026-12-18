<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\Central\User;
use Illuminate\Support\Facades\Gate;
use Mockery;
use Tests\TestCase;

class UserAccessPolicyTest extends TestCase
{
    public function test_superadmin_cannot_override_primary_account_protection(): void
    {
        $actor = Mockery::mock(User::class)->makePartial();
        $actor->id = 2;
        $actor->shouldReceive('hasRole')->with('SuperAdmin', 'web')->andReturn(true);

        $primary = new User();
        $primary->id = 1;

        $gate = Gate::forUser($actor);

        $this->assertTrue($gate->allows('create', User::class));
        $this->assertTrue($gate->denies('manage', $primary));
        $this->assertTrue($gate->denies('suspend', $primary));
        $this->assertTrue($gate->denies('forceDelete', $primary));
        $this->assertTrue($gate->denies('delete', $actor));
        $this->assertTrue($gate->denies('suspend', $actor));
    }

    public function test_guest_cannot_create_central_users(): void
    {
        $this->assertTrue(Gate::forUser(null)->denies('create', User::class));
    }
}
