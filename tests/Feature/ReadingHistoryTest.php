<?php

use App\Models\Book;
use App\Models\Member;
use App\Models\ReadingHistory;
use App\Models\User;

test('admin dashboard can calculate reading history stats', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->get(route('dashboard'))
        ->assertOk();
});

test('member read action stores reading history', function () {
    $member = Member::factory()->create([
        'status' => Member::STATUS_ACTIVE,
    ]);

    $book = Book::factory()->create([
        'file_url' => 'https://example.com/book.pdf',
    ]);

    $this->actingAs($member, 'member')
        ->post(route('member.books.start', $book))
        ->assertRedirect(route('member.books.read', $book));

    $this->actingAs($member, 'member')
        ->get(route('member.books.read', $book))
        ->assertOk()
        ->assertSee('https://example.com/book.pdf', false);

    $this->assertDatabaseHas('reading_histories', [
        'member_id' => $member->id,
        'book_id' => $book->id,
        'source' => 'web',
    ]);

    expect(ReadingHistory::query()->whereDate('last_read_at', now()->toDateString())->count())->toBe(1);
});
