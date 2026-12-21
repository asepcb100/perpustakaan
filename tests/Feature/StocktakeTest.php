<?php

use App\Enums\CopyCondition;
use App\Enums\CopyLocation;
use App\Enums\StocktakeStatus;
use App\Models\Book;
use App\Models\BookCopy;
use App\Models\Shelf;
use App\Models\Stocktake;
use App\Models\User;

function createStocktake(User $user, ?Shelf $shelf = null, StocktakeStatus $status = StocktakeStatus::Draft): Stocktake
{
    return Stocktake::create([
        'code' => 'SO-'.now()->format('Ym').'-'.str_pad((string) Stocktake::count() + 1, 4, '0', STR_PAD_LEFT),
        'title' => 'Stok Opname Uji',
        'shelf_id' => $shelf?->id,
        'status' => $status,
        'created_by' => $user->id,
        'note' => 'Catatan uji.',
    ]);
}

it('renders stocktake pages and stores a new session', function () {
    $user = User::factory()->create();
    $shelf = Shelf::factory()->create(['code' => 'RAK-SO1']);

    $this->actingAs($user)->get(route('stocktakes.index'))->assertOk()->assertSee('Stok Opname');
    $this->actingAs($user)->get(route('stocktakes.create'))->assertOk()->assertSee('Tambah Sesi Stok Opname');

    $this->actingAs($user)
        ->post(route('stocktakes.store'), [
            'title' => 'Opname Rak Satu',
            'shelf_id' => $shelf->id,
            'status' => StocktakeStatus::Draft->value,
            'created_by' => $user->id,
            'note' => 'Audit awal.',
        ])
        ->assertSessionHasNoErrors();

    $stocktake = Stocktake::firstOrFail();

    expect($stocktake->code)->toStartWith('SO-')
        ->and($stocktake->status)->toBe(StocktakeStatus::Draft)
        ->and($stocktake->started_at)->toBeNull();

    $this->actingAs($user)->get(route('stocktakes.show', $stocktake))->assertOk()->assertSee('Hasil Pemeriksaan');
    $this->actingAs($user)->get(route('stocktakes.edit', $stocktake))->assertOk()->assertSee('Edit Sesi Stok Opname');
});

it('adds, updates, loads, and removes stocktake items', function () {
    $user = User::factory()->create();
    $shelf = Shelf::factory()->create(['code' => 'RAK-SO2']);
    $book = Book::factory()->create(['title' => 'Buku Audit']);
    $copy = BookCopy::factory()->for($book)->create([
        'shelf_id' => $shelf->id,
        'inventory_number' => 'INV-SO-001',
        'barcode' => 'BC-SO-001',
        'location' => CopyLocation::DiRak,
        'condition' => CopyCondition::Baik,
    ]);
    $stocktake = createStocktake($user, $shelf);

    $this->actingAs($user)
        ->post(route('stocktakes.items.store', $stocktake), [
            'book_copy_id' => $copy->id,
            'found_location' => CopyLocation::DiRak->value,
            'found_condition' => CopyCondition::Baik->value,
            'note' => 'Ditemukan di rak.',
        ])
        ->assertSessionHas('success');

    $item = $stocktake->items()->firstOrFail();

    expect($item->expected_location)->toBe(CopyLocation::DiRak->value)
        ->and($item->expected_condition)->toBe(CopyCondition::Baik->value)
        ->and($item->is_matched)->toBeTrue();

    $this->actingAs($user)
        ->post(route('stocktakes.items.store', $stocktake), ['book_copy_id' => $copy->id])
        ->assertSessionHas('error');

    $this->actingAs($user)
        ->put(route('stocktakes.items.update', [$stocktake, $item]), [
            'found_location' => CopyLocation::DiRak->value,
            'found_condition' => CopyCondition::Rusak->value,
            'note' => 'Rusak ringan.',
        ])
        ->assertSessionHas('success');

    expect($item->fresh()->is_matched)->toBeFalse()
        ->and($item->fresh()->found_condition)->toBe(CopyCondition::Rusak->value);

    $this->actingAs($user)
        ->delete(route('stocktakes.items.destroy', [$stocktake, $item]))
        ->assertSessionHas('success');

    expect($stocktake->items()->count())->toBe(0);

    $this->actingAs($user)
        ->post(route('stocktakes.items.load-shelf', $stocktake))
        ->assertSessionHas('success');

    $loaded = $stocktake->items()->firstOrFail();

    expect($loaded->found_location)->toBeNull()
        ->and($loaded->found_condition)->toBeNull()
        ->and($loaded->is_matched)->toBeFalse();
});

it('locks completed sessions and guards deletion', function () {
    $user = User::factory()->create();
    $shelf = Shelf::factory()->create(['code' => 'RAK-SO3']);
    $copy = BookCopy::factory()->create(['shelf_id' => $shelf->id]);
    $stocktake = createStocktake($user, $shelf);

    $this->actingAs($user)
        ->put(route('stocktakes.update', $stocktake), [
            'title' => 'Opname Selesai',
            'shelf_id' => $shelf->id,
            'status' => StocktakeStatus::Selesai->value,
            'created_by' => $user->id,
            'note' => '',
        ])
        ->assertSessionHasNoErrors();

    $stocktake->refresh();

    expect($stocktake->status)->toBe(StocktakeStatus::Selesai)
        ->and($stocktake->started_at)->not->toBeNull()
        ->and($stocktake->finished_at)->not->toBeNull();

    $this->actingAs($user)
        ->post(route('stocktakes.items.store', $stocktake), ['book_copy_id' => $copy->id])
        ->assertSessionHas('error');

    $this->actingAs($user)
        ->delete(route('stocktakes.destroy', $stocktake))
        ->assertSessionHas('error');

    expect($stocktake->fresh())->not->toBeNull();

    $stocktake->update(['status' => StocktakeStatus::Draft]);
    $stocktake->items()->create([
        'book_copy_id' => $copy->id,
        'expected_location' => CopyLocation::DiRak->value,
        'expected_condition' => CopyCondition::Baik->value,
        'is_matched' => false,
    ]);

    $this->actingAs($user)
        ->delete(route('stocktakes.destroy', $stocktake))
        ->assertSessionHas('success');

    expect(Stocktake::find($stocktake->id))->toBeNull()
        ->and($stocktake->items()->count())->toBe(0);
});
