<?php

use App\Models\Member;
use App\Models\MemberType;

test('member registration screen can be rendered', function () {
    $response = $this->get(route('member.register'));

    $response->assertStatus(200)
        ->assertSee('Buat akun anggota')
        ->assertSee('show.password')
        ->assertSee('show.password_confirmation')
        ->assertSee('Konfirmasi Kata Sandi');
});

test('member registration validation messages are Indonesian', function () {
    $this->post(route('member.register.store'), [])
        ->assertSessionHasErrors([
            'name' => 'Nama lengkap wajib diisi.',
            'email' => 'Email wajib diisi.',
            'password' => 'Kata sandi wajib diisi.',
        ]);
});

test('new members register with pending status', function () {
    MemberType::factory()->create(['code' => 'SISWA']);

    $response = $this->post(route('member.register.store'), [
        'name' => 'Test Member',
        'email' => 'member@example.com',
        'password' => 'password',
        'password_confirmation' => 'password',
    ]);

    $this->assertGuest('member');
    $response->assertRedirect(route('login'));

    $this->assertDatabaseHas('members', [
        'email' => 'member@example.com',
        'status' => Member::STATUS_PENDING,
    ]);

    $member = Member::query()->where('email', 'member@example.com')->firstOrFail();

    $this->assertDatabaseHas('activity_log', [
        'subject_type' => Member::class,
        'subject_id' => $member->id,
        'event' => 'created',
    ]);
});
