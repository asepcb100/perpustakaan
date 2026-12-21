<?php

use App\Models\Member;
use App\Models\User;

test('admin can restore a soft deleted member', function () {
    $this->actingAs(User::factory()->create());

    $member = Member::factory()->create([
        'name' => 'Asep Test',
        'email' => 'asep@example.com',
    ]);
    $member->delete();

    $this->get(route('members.index', ['view' => 'trash']))
        ->assertOk()
        ->assertSee('Asep Test')
        ->assertSee('Pulihkan');

    $this->post(route('members.restore', $member))
        ->assertRedirect(route('members.index'))
        ->assertSessionHas('success', 'Anggota berhasil dipulihkan.');

    expect($member->fresh()->trashed())->toBeFalse();
});
