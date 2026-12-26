<?php

use Illuminate\Support\Facades\Event;
use Livewire\Component;
use Livewire\Livewire;
use Livewire\LivewireServiceProvider;

class WireModelProperty extends Component
{
    public static string $tag = '';

    public array $rows = ['foo' => ['value' => null]];

    public function render(): string
    {
        return '<div>@foreach ($rows as $key => $row)'.self::$tag.'@endforeach</div>';
    }
}

dataset('bound', [
    'input' => '<x-input wire:model="rows.{{ $key }}.value" />',
    'checkbox' => '<x-checkbox wire:model="rows.{{ $key }}.value" />',
    'number' => '<x-number wire:model.live.debounce.500ms="rows.{{ $key }}.value" />',
    'date' => '<x-date wire:model.live="rows.{{ $key }}.value" />',
    'select.styled' => '<x-select.styled wire:model="rows.{{ $key }}.value" :options="[]" />',
    'tab' => '<x-tab wire:model="rows.{{ $key }}.value"><x-tab.items tab="Foo">Bar</x-tab.items></x-tab>',
    'step' => '<x-step wire:model="rows.{{ $key }}.value"><x-step.items step="1" title="Foo">Bar</x-step.items></x-step>',
]);

beforeEach(function () {
    $this->withViewErrors([]);

    app()->register(LivewireServiceProvider::class);
});

// The key of a public array is written by the browser through the update
// request. The payload carries no quotes because Blade would escape them.
it('cannot run php from a key sent by the browser', function (string $tag) {
    WireModelProperty::$tag = $tag;

    $executed = false;

    Event::listen('p', function () use (&$executed): bool {
        return $executed = true;
    });

    Livewire::test(WireModelProperty::class)
        ->set('rows.{{ count(event(chr(112))) }}.value')
        ->assertOk();

    expect($executed)->toBeFalse();
})->with('bound');

it('cannot leave the javascript string from a key sent by the browser', function (string $tag) {
    WireModelProperty::$tag = $tag;

    $html = Livewire::test(WireModelProperty::class)
        ->set("rows.'),alert(1),('.value")
        ->html();

    preg_match_all('/\sx-[\w:.\-]+="([^"]*)"/', $html, $attributes);

    // What Alpine evaluates is the attribute after the browser decodes it.
    $expressions = html_entity_decode(implode("\n", $attributes[1]), ENT_QUOTES);

    expect($expressions)->not->toContain("'),alert(1)");
})->with('bound');
