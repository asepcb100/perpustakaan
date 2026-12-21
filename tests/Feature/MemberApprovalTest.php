<?php

use App\Models\Member;
use App\Models\User;

test('member approval page renders pending members for admin', function () {
    $user = User::factory()->create();
    $pending = Member::factory()->create(['status' => Member::STATUS_PENDING]);
    $active = Member::factory()->create(['status' => Member::STATUS_ACTIVE]);

    $this->actingAs($user)
        ->get(route('member-approvals.index'))
        ->assertOk()
        ->assertSee('Persetujuan Member')
        ->assertSee('Modul Anda')
        ->assertSee('Form Kunjungan')
        ->assertSee('Setujui pendaftaran?')
        ->assertSee('Tolak pendaftaran?')
        ->assertSee('No. Anggota')
        ->assertSee($pending->name)
        ->assertDontSee($active->name);
});

test('admin can approve a pending member', function () {
    $user = User::factory()->create();
    $pending = Member::factory()->create(['status' => Member::STATUS_PENDING]);

    $this->actingAs($user)
        ->post(route('member-approvals.approve', $pending))
        ->assertRedirect();

    expect($pending->fresh()->status)->toBe(Member::STATUS_ACTIVE);
});

test('dashboard pending member card links to approvals', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->get(route('dashboard'))
        ->assertOk()
        ->assertSee('Member Menunggu')
        ->assertSee(route('member-approvals.index'));
});
