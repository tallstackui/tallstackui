<?php

use Illuminate\View\ComponentAttributeBag;
use Livewire\LivewireServiceProvider;
use TallStackUi\Support\Blade\Wireable;

test('class should have constructor')
    ->expect(Wireable::class)
    ->toHaveConstructor();

test('class has method', function (string $method) {
    expect(Wireable::class)->toHaveMethod($method);
})->with([
    'entangle',
    'json',
    'wire',
]);

it('can entangle the property the attribute names', function (string $property, string $expected) {
    app()->register(LivewireServiceProvider::class);

    $wireable = new Wireable(new ComponentAttributeBag(['wire:model' => $property]), livewire: true);

    expect($wireable->entangle())->toBe($expected);
})->with([
    'plain' => ['rows.0.name', '$wire.entangle(\'rows.0.name\')'],
    'blade echo' => ['rows.{{ 7 * 191 }}', '$wire.entangle(\'rows.{{ 7 * 191 }}\')'],
    'blade directive' => ['rows.@php(1)', '$wire.entangle(\'rows.@php(1)\')'],
    'escaped ampersand' => [e('rows.R&D'), '$wire.entangle(\'rows.R\u0026D\')'],
    'escaped quote' => [e("rows.O'Brien"), '$wire.entangle(\'rows.O\u0027Brien\')'],
]);

it('can entangle according to the modifier', function (string $attribute, bool $defer, string $expected) {
    app()->register(LivewireServiceProvider::class);

    $wireable = new Wireable(new ComponentAttributeBag([$attribute => 'name']), livewire: true);

    expect($wireable->entangle($defer))->toBe($expected);
})->with([
    'deferred' => ['wire:model', false, '$wire.entangle(\'name\')'],
    'live' => ['wire:model.live', false, '$wire.entangle(\'name\').live'],
    'blur' => ['wire:model.blur', false, '$wire.entangle(\'name\').live'],
    'live forced to defer' => ['wire:model.live.debounce.500ms', true, '$wire.entangle(\'name\')'],
]);

it('cannot entangle outside of livewire', function () {
    app()->register(LivewireServiceProvider::class);

    $wireable = new Wireable(new ComponentAttributeBag(['wire:model' => 'name']), livewire: false);

    expect($wireable->entangle())->toBe('null');
});
