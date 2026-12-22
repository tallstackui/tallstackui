<?php

use Illuminate\Support\Facades\Blade;
use Livewire\Component;
use Livewire\Livewire;
use Livewire\LivewireServiceProvider;

function asterisks(string $html): int
{
    return substr_count($html, 'font-bold text-red-500 not-italic');
}

dataset('fields', [
    'label' => '<x-label %s />',
    'input' => '<x-input name="field" %s />',
    'number' => '<x-number name="field" %s />',
    'textarea' => '<x-textarea name="field" %s />',
    'password' => '<x-password name="field" %s />',
    'currency' => '<x-currency name="field" %s />',
    'date' => '<x-date name="field" %s />',
    'time' => '<x-time name="field" %s />',
    'color' => '<x-color name="field" %s />',
    'range' => '<x-range name="field" %s />',
    'tag' => '<x-tag name="field" %s />',
    'pin' => '<x-pin name="field" length="4" %s />',
    'autocomplete' => '<x-autocomplete name="field" :items="[\'foo\']" %s />',
    'select.native' => '<x-select.native name="field" :options="[\'foo\']" %s />',
    'select.styled' => '<x-select.styled name="field" :options="[\'foo\']" %s />',
    'input.select' => '<x-input.select name="field" %s><x-slot:right><x-select.styled :options="[\'foo\']" /></x-slot:right></x-input.select>',
    'upload.async' => '<x-upload.async name="field" route="/upload" %s />',
    'swap' => '<x-swap name="field" :options="[\'foo\']" %s />',
    'editor' => '<x-editor name="field" %s />',
    'checkbox' => '<x-checkbox name="field" %s />',
    'toggle' => '<x-toggle name="field" %s />',
]);

beforeEach(fn () => $this->withViewErrors([]));

it('can render the asterisk through the required attribute', function (string $field) {
    expect(asterisks(Blade::render(sprintf($field, 'label="Foo" required'))))->toBe(1);
})->with('fields');

it('can render the asterisk through the label convention', function (string $field) {
    expect(asterisks(Blade::render(sprintf($field, 'label="Foo *"'))))->toBe(1);
})->with('fields');

it('cannot render the asterisk twice', function (string $field) {
    $html = Blade::render(sprintf($field, 'label="Foo *" required'));

    expect(asterisks($html))->toBe(1)
        ->and($html)->not->toMatch('/Foo \*\s*</');
})->with('fields');

it('cannot render the asterisk when it is not required', function (string $field, string $attributes) {
    expect(asterisks(Blade::render(sprintf($field, $attributes))))->toBe(0);
})->with('fields')->with([
    'absent' => 'label="Foo"',
    'false' => 'label="Foo" :required="false"',
]);

it('can render the asterisk inside livewire', function (string $field) {
    app()->register(LivewireServiceProvider::class);

    $component = new class extends Component
    {
        public string $field = '';

        public mixed $value = null;

        public function render(): string
        {
            return "<div>{$this->field}</div>";
        }
    };

    expect(asterisks(Livewire::test($component, ['field' => $field])->html()))->toBe(1);
})->with([
    'upload' => '<x-upload wire:model="value" label="Foo" required />',
    'signature' => '<x-signature wire:model="value" label="Foo" required />',
]);

it('can keep the native required attribute', function (string $field) {
    expect(Blade::render(sprintf($field, 'label="Foo" required')))->toMatch('/<(input|select|textarea)[^>]*\srequired/');
})->with([
    'input' => '<x-input name="field" %s />',
    'textarea' => '<x-textarea name="field" %s />',
    'autocomplete' => '<x-autocomplete name="field" :items="[\'foo\']" %s />',
    'select.native' => '<x-select.native name="field" :options="[\'foo\']" %s />',
    'checkbox' => '<x-checkbox name="field" %s />',
]);

it('can render the asterisk next to a label slot', function (string $component) {
    $html = Blade::render("<x-{$component} required><x-slot:label>I agree to the <a href=\"/terms\">terms</a></x-slot:label></x-{$component}>");

    expect(asterisks($html))->toBe(1)
        ->and($html)->toContain('<a href="/terms">terms</a>');
})->with(['checkbox', 'toggle']);

it('cannot mark a single radio option', function () {
    expect(asterisks(Blade::render('<x-radio name="plan" label="Foo" required />')))->toBe(0);
});

it('cannot mark the quantity filter of the table', function () {
    $html = Blade::render('<x-table :$headers :$rows filter />', [
        'headers' => [['index' => 'name', 'label' => 'Name']],
        'rows' => [['name' => 'Foo']],
    ]);

    expect($html)->toContain('Quantity')
        ->and(asterisks($html))->toBe(0);
});
