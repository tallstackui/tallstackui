<?php

use Illuminate\Support\Facades\Blade;

beforeEach(function () {
    config()->set('ts-ui.debug', ['status' => true, 'environments' => ['staging'], 'ignore' => []]);

    // Debug mode never runs while the environment is [testing].
    app()->detectEnvironment(fn (): string => 'staging');
});

afterEach(fn () => app()->detectEnvironment(fn (): string => 'testing'));

it('can render the component next to its debug details', function () {
    expect(Blade::render('<x-alert text="Foo" color="red" />'))
        ->toContain('Foo')
        ->toContain('x-tooltip=')
        ->toContain('color: &lt;span');
});

it('cannot compile the data a component renders', function (string $view) {
    $html = Blade::render($view, ['name' => '{{ 7 * 191 }} @php(print(7 * 191))']);

    expect($html)
        ->toContain('{{ 7 * 191 }} @php(print(7 * 191))')
        ->not->toContain('1337');
})->with([
    'slot' => '<x-alert>{{ $name }}</x-alert>',
    'attribute' => '<x-alert :text="$name" />',
]);
