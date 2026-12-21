<?php

use App\Models\SiteVisit;
use App\Models\User;
use Illuminate\Support\Facades\Cache;

beforeEach(function () {
    Cache::flush();
});

it('records a throttled website visit for public pages', function () {
    $this->get('/')->assertOk();

    expect(SiteVisit::count())->toBe(1)
        ->and(SiteVisit::first()->path)->toBe('/');

    $this->get('/')->assertOk();

    expect(SiteVisit::count())->toBe(1);
});

it('records catalog visits with their route name', function () {
    $this->get('/katalog')->assertOk();

    expect(SiteVisit::count())->toBe(1)
        ->and(SiteVisit::first()->route_name)->toBe('landing-page.catalog');
});

it('does not record admin module requests as website visits', function () {
    $user = User::factory()->create();

    $this->actingAs($user)->get('/modules/books')->assertOk();

    expect(SiteVisit::count())->toBe(0);
});
