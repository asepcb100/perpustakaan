<?php

use App\Models\Member;
use App\Models\User;
use Laravel\Socialite\Facades\Socialite;
use Laravel\Socialite\Two\User as SocialiteUser;

test('login screen can be rendered', function () {
    $response = $this->get('/login');

    $response->assertStatus(200)
        ->assertSee('Kembali ke Beranda')
        ->assertSee(route('home'), false);
});

test('users can authenticate using the login screen', function () {
    $user = User::factory()->create();

    $response = $this->post(route('admin.login.store'), [
        'email' => $user->email,
        'password' => 'password',
    ]);

    $this->assertAuthenticated('web');
    $response->assertRedirect(route('dashboard', absolute: false));
});

test('users can not authenticate with invalid password', function () {
    $user = User::factory()->create();

    $this->post(route('admin.login.store'), [
        'email' => $user->email,
        'password' => 'wrong-password',
    ]);

    $this->assertGuest();
});

test('users can logout', function () {
    $user = User::factory()->create();

    $response = $this->actingAs($user)->post('/logout');

    $this->assertGuest();
    $response->assertRedirect('/');
});

test('authenticated members are redirected away from member login', function () {
    $member = Member::factory()->create();

    $this->actingAs($member, 'member')
        ->get(route('login'))
        ->assertRedirect(route('member.dashboard'));
});

test('authenticated users are redirected away from admin login', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->get(route('admin.login'))
        ->assertRedirect(route('dashboard', absolute: false));
});

test('google login re-registers a soft deleted member', function () {
    $member = Member::factory()->create([
        'email' => 'asepcb100@gmail.com',
        'google_id' => '108224883175888111169',
        'google_email' => 'asepcb100@gmail.com',
        'status' => Member::STATUS_ACTIVE,
    ]);
    $member->delete();

    $googleUser = Mockery::mock(SocialiteUser::class);
    $googleUser->shouldReceive('getId')->andReturn('108224883175888111169');
    $googleUser->shouldReceive('getEmail')->andReturn('asepcb100@gmail.com');
    $googleUser->shouldReceive('getName')->andReturn('Asep Septian');
    $googleUser->shouldReceive('getNickname')->andReturn(null);
    $googleUser->shouldReceive('getAvatar')->andReturn(null);

    $driver = Mockery::mock();
    $driver->shouldReceive('user')->andReturn($googleUser);

    Socialite::shouldReceive('driver')->with('google')->andReturn($driver);

    $this->get(route('google.callback'))
        ->assertRedirect(route('member.pending'));

    $this->assertAuthenticated('member')
        ->get(route('member.dashboard'))
        ->assertRedirect(route('member.pending'));

    $this->get(route('member.pending'))
        ->assertOk()
        ->assertSee('Menunggu Persetujuan');

    expect(Member::withTrashed()->count())->toBe(2)
        ->and($member->fresh()->google_id)->toBeNull()
        ->and(Member::query()->where('google_id', '108224883175888111169')->first()?->status)->toBe(Member::STATUS_PENDING);
});

test('pending member can log in and sees the waiting page', function () {
    $member = Member::factory()->create([
        'email' => 'pending@example.com',
        'password' => 'password',
        'status' => Member::STATUS_PENDING,
    ]);

    $this->post('/login', [
        'email' => 'pending@example.com',
        'password' => 'password',
    ])->assertRedirect(route('member.pending'));

    $this->assertAuthenticatedAs($member, 'member');

    $this->get(route('member.dashboard'))
        ->assertRedirect(route('member.pending'));

    $this->get(route('member.pending'))
        ->assertOk()
        ->assertSee('Menunggu Persetujuan');
});
