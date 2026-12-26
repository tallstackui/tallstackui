<?php

use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Route;
use TallStackUi\Components\Layout\SideBar\Item\Component;
use Tests\TestCase;

uses(TestCase::class)->group('Feature');

it('can render with text')
    ->expect('<x-side-bar.item text="Settings" />')
    ->render()
    ->toContain('Settings');

it('can render with href attribute')
    ->expect('<x-side-bar.item text="Dashboard" href="https://example.com" />')
    ->render()
    ->toContain('Dashboard')
    ->toContain('https://example.com');

it('does not match when there is no current route', function () {
    // Error views render with no route resolved at all, which is the worst
    // possible moment to throw: the page is already an error page.
    $component = <<<'HTML'
    <x-side-bar smart>
        <x-side-bar.item text="Reports" route="https://example.com/reports" />
    </x-side-bar>
    HTML;

    expect($component)->render()->toContain('Reports');
});

it('sizes the collapsed group flyout from the trigger to the viewport', function () {
    $component = <<<'HTML'
    <x-side-bar collapsible>
        <x-side-bar.item text="Settings">
            <x-side-bar.item text="General" href="#" />
        </x-side-bar.item>
    </x-side-bar>
    HTML;

    expect($component)->render()
        ->toContain('tallstackui_sidebarFlyout')
        ->toContain('data-flyout-scroll')
        ->toContain('max-h-[calc(100dvh-2rem)]')
        ->not->toContain('min(24rem');
});

it('connects the items of a group through the tree lines', function () {
    $component = <<<'HTML'
    <x-side-bar>
        <x-side-bar.item text="Settings">
            <x-side-bar.item text="General" href="#" />
            <x-side-bar.item text="Advanced">
                <x-side-bar.item text="Cache" href="#" />
            </x-side-bar.item>
        </x-side-bar.item>
    </x-side-bar>
    HTML;

    $tree = app(Component::class)->customization();

    expect($component)->render()
        ->toContain($tree['item.wrapper.tree'])
        ->toContain($tree['group.tree'])
        ->toContain($tree['group.button.tree'])
        ->not->toContain($tree['item.wrapper.border']);
});

it('keeps the plain border when the tree lines are turned off', function () {
    $component = <<<'HTML'
    <x-side-bar :tree="false">
        <x-side-bar.item text="Settings">
            <x-side-bar.item text="General" href="#" />
            <x-side-bar.item text="Advanced">
                <x-side-bar.item text="Cache" href="#" />
            </x-side-bar.item>
        </x-side-bar.item>
    </x-side-bar>
    HTML;

    $tree = app(Component::class)->customization();

    expect($component)->render()
        ->toContain($tree['item.wrapper.border'])
        ->not->toContain($tree['item.wrapper.tree'])
        ->not->toContain($tree['group.tree'])
        ->not->toContain($tree['group.button.tree']);
});

it('does not match when the current route has no name', function () {
    // A route declared without ->name() has no name to feed back into route().
    Route::get('/reports', fn (): string => Blade::render(<<<'HTML'
    <x-side-bar smart>
        <x-side-bar.item text="Reports" route="https://example.com/reports" />
    </x-side-bar>
    HTML));

    $this->get('/reports')
        ->assertOk()
        ->assertSee('Reports');
});

it('matches through match when the item also has a route', function () {
    Route::get('/orders', fn (): string => '')->name('orders.index');
    Route::get('/users', fn (): string => '')->name('users.index');

    Route::get('/orders/{order}', fn (): string => Blade::render(<<<'HTML'
    <x-side-bar smart>
        <x-side-bar.item text="Orders" :route="route('orders.index')" match="orders.*" />
        <x-side-bar.item text="Users" :route="route('users.index')" match="users.*" />
    </x-side-bar>
    HTML))->name('orders.show');

    $html = $this->get('/orders/5')->assertOk()->getContent();

    // The sidebar renders its slot twice, for the mobile drawer and for the desktop panel.
    expect(substr_count($html, 'aria-current="page"'))->toBe(2);
});

it('still matches through the route when the item also has a match', function () {
    Route::get('/users', fn (): string => '')->name('users.index');

    Route::get('/orders', fn (): string => Blade::render(<<<'HTML'
    <x-side-bar smart>
        <x-side-bar.item text="Orders" :route="route('orders.index')" match="invoices.*" />
        <x-side-bar.item text="Users" :route="route('users.index')" match="users.*" />
    </x-side-bar>
    HTML))->name('orders.index');

    $html = $this->get('/orders')->assertOk()->getContent();

    expect(substr_count($html, 'aria-current="page"'))->toBe(2);
});

it('links to the URL of a named route', function () {
    Route::get('/users/create', fn (): string => '')->name('users.create');

    // The framework indexes the route names on boot, before these routes exist.
    Route::getRoutes()->refreshNameLookups();

    expect('<x-side-bar.item text="Create user" route="users.create" />')
        ->render()
        ->toContain('href="'.route('users.create').'"');
});

it('matches through a named route', function () {
    Route::get('/users', fn (): string => '')->name('users.index');

    Route::get('/users/create', fn (): string => Blade::render(<<<'HTML'
    <x-side-bar smart>
        <x-side-bar.item text="Create user" route="users.create" />
        <x-side-bar.item text="Users" route="users.index" />
    </x-side-bar>
    HTML))->name('users.create');

    $html = $this->get('/users/create')->assertOk()->getContent();

    // The sidebar renders its slot twice, for the mobile drawer and for the desktop panel.
    expect(substr_count($html, 'aria-current="page"'))->toBe(2);
});

it('keeps a route that is not a resolvable name as given', function (string $route) {
    Route::get('/users/{user}', fn (): string => '')->name('users.show');

    Route::getRoutes()->refreshNameLookups();

    expect('<x-side-bar.item text="Users" route="'.$route.'" />')
        ->render()
        ->toContain('href="'.$route.'"');
})->with([
    'path' => '/users/create',
    'absolute URL' => 'https://example.com/users/create',
    'anchor' => '#',
    'unknown name' => 'users.unknown',
    'name with a required parameter' => 'users.show',
]);

it('matches on a view route', function (string $uri, string $visit, array $parameters) {
    Route::get('/home', fn (): string => '')->name('home');
    Route::view($uri, 'welcome')->name('page');

    // The view route stays as the current one after the request.
    $this->get($visit)->assertOk();

    $html = Blade::render(<<<'HTML'
    <x-side-bar smart>
        <x-side-bar.item text="Page" :route="route('page', $parameters)" />
        <x-side-bar.item text="Home" :route="route('home')" />
    </x-side-bar>
    HTML, ['parameters' => $parameters]);

    // The sidebar renders its slot twice, for the mobile drawer and for the desktop panel.
    expect(substr_count($html, 'aria-current="page"'))->toBe(2);
})->with([
    'without parameters' => ['/reports', '/reports', []],
    'with a required parameter' => ['/reports/{report}', '/reports/5', ['report' => 5]],
]);

it('does not match a view route visited with another parameter', function () {
    Route::view('/reports/{report}', 'welcome')->name('page');

    $this->get('/reports/5')->assertOk();

    expect('<x-side-bar smart><x-side-bar.item text="Page" :route="route(\'page\', 6)" /></x-side-bar>')
        ->render()
        ->not->toContain('aria-current="page"');
});
