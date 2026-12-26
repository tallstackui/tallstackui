<?php

use Illuminate\Support\Collection;
use Illuminate\View\ViewException;
use TallStackUi\Components\Form\Checkbox\Group\Component;
use Tests\TestCase;

uses(TestCase::class)->group('Feature');

beforeEach(function () {
    $this->components = config('ts-ui.components');
});

afterEach(function () {
    config()->set('ts-ui.components', $this->components);

    __ts_get_component_configuration(Component::class, flush: true);
});

it('can render')
    ->expect('<x-checkbox.group :options="$options" />')
    ->render(['options' => [['label' => 'Newsletter', 'value' => 'newsletter']]])
    ->toContain('<fieldset')
    ->toContain('type="checkbox"')
    ->toContain('value="newsletter"')
    ->toContain('Newsletter')
    ->toContain('form-checkbox');

it('can render with the list variant by default')
    ->expect('<x-checkbox.group :options="$options" />')
    ->render(['options' => [['label' => 'Newsletter', 'value' => 'newsletter']]])
    ->toContain('first:rounded-t-md')
    ->toContain('border-b-0')
    ->toContain('last:border-b')
    ->not->toContain('-space-y-px');

it('can render with the card variant')
    ->expect('<x-checkbox.group card :options="$options" />')
    ->render(['options' => [['label' => 'Newsletter', 'value' => 'newsletter']]])
    ->toContain('grid gap-3')
    ->toContain('grid-cols-1 sm:grid-cols-3')
    ->not->toContain('sr-only');

it('can render with the panel variant hiding the control and showing the check')
    ->expect('<x-checkbox.group panel :options="$options" />')
    ->render(['options' => [['label' => 'Newsletter', 'value' => 'newsletter']]])
    ->toContain('sr-only')
    ->toContain('group-has-checked:visible');

it('can render with the inline variant')
    ->expect('<x-checkbox.group inline :options="$options" />')
    ->render(['options' => [['label' => 'Bold', 'value' => 'bold', 'aside' => 'Skipped']]])
    ->toContain('inline-flex rounded-md')
    ->toContain('border-r-0')
    ->toContain('last:border-r')
    ->not->toContain('-space-x-px')
    ->toContain('sr-only')
    ->toContain('has-checked:bg-primary-50')
    ->not->toContain('has-checked:bg-primary-500')
    ->not->toContain('Skipped');

it('can render with columns')
    ->expect('<x-checkbox.group card :columns="4" :options="$options" />')
    ->render(['options' => [['label' => 'Newsletter', 'value' => 'newsletter']]])
    ->toContain('grid-cols-1 sm:grid-cols-2 lg:grid-cols-4');

it('can render taking the first variant flag when more than one is given')
    ->expect('<x-checkbox.group card panel inline :options="$options" />')
    ->render(['options' => [['label' => 'Newsletter', 'value' => 'newsletter']]])
    ->toContain('grid gap-3')
    ->not->toContain('sr-only');

it('can render without leaking the variant flag into the markup')
    ->expect('<x-checkbox.group panel :options="$options" />')
    ->render(['options' => [['label' => 'Newsletter', 'value' => 'newsletter']]])
    ->not->toContain('panel="');

it('can render with description, aside, icon and badge')
    ->expect('<x-checkbox.group :options="$options" />')
    ->render(['options' => [[
        'label' => 'Newsletter',
        'value' => 'newsletter',
        'description' => 'Weekly digest',
        'aside' => 'Free',
        'icon' => 'envelope',
        'badge' => 'New',
    ]]])
    ->toContain('Weekly digest')
    ->toContain('Free')
    ->toContain('New')
    ->toContain('<svg');

it('can render with a disabled option')
    ->expect('<x-checkbox.group :options="$options" />')
    ->render(['options' => [['label' => 'Legacy', 'value' => 'legacy', 'disabled' => true]]])
    ->toContain('disabled')
    ->toContain('cursor-not-allowed');

it('can render with a label and a hint')
    ->expect('<x-checkbox.group label="Features" hint="Pick as many as you want" :options="$options" />')
    ->render(['options' => [['label' => 'Newsletter', 'value' => 'newsletter']]])
    ->toContain('<legend')
    ->toContain('Features')
    ->toContain('Pick as many as you want');

it('can render with a different color')
    ->expect('<x-checkbox.group color="green" :options="$options" />')
    ->render(['options' => [['label' => 'Newsletter', 'value' => 'newsletter']]])
    ->toContain('has-checked:bg-green-50')
    ->toContain('has-checked:border-green-500');

it('can render remapping the option keys')
    ->expect('<x-checkbox.group select="label:name|value:id|badge:tag" :options="$options" />')
    ->render(['options' => [['name' => 'Alpha', 'id' => 1, 'tag' => 'Beta']]])
    ->toContain('Alpha')
    ->toContain('value="1"')
    ->toContain('Beta');

it('can render remapping the option keys from the global configuration', function () {
    config()->set('ts-ui.components', [
        ...config('ts-ui.components'),
        'checkbox.group' => [Component::class, ['select' => 'label:name|value:id|badge:tag']],
    ]);

    __ts_get_component_configuration(Component::class, flush: true);

    expect('<x-checkbox.group :options="$options" />')
        ->render(['options' => [['name' => 'Alpha', 'id' => 1, 'tag' => 'Beta']]])
        ->toContain('Alpha')
        ->toContain('value="1"')
        ->toContain('Beta');
});

it('can override the global configuration keys inline', function () {
    config()->set('ts-ui.components', [
        ...config('ts-ui.components'),
        'checkbox.group' => [Component::class, ['select' => 'label:name|value:id']],
    ]);

    __ts_get_component_configuration(Component::class, flush: true);

    expect('<x-checkbox.group select="label:title|value:uuid" :options="$options" />')
        ->render(['options' => [['title' => 'Alpha', 'uuid' => 1]]])
        ->toContain('Alpha')
        ->toContain('value="1"');
});

it('can render options given as a collection', function () {
    $options = new Collection([['label' => 'Newsletter', 'value' => 'newsletter']]);

    expect('<x-checkbox.group :options="$options" />')
        ->render(compact('options'))
        ->toContain('value="newsletter"');
});

it('can render checking every option present in the value array out of livewire', function () {
    $html = Blade::render('<x-checkbox.group name="features[]" :value="$value" :options="$options" />', [
        'value' => ['newsletter', 'reports'],
        'options' => [
            ['label' => 'Newsletter', 'value' => 'newsletter'],
            ['label' => 'Alerts', 'value' => 'alerts'],
            ['label' => 'Reports', 'value' => 'reports'],
        ],
    ]);

    $inputs = [];

    preg_match_all('/<input\b[^>]*>/', $html, $inputs);

    expect($inputs[0])->toHaveCount(3)
        ->and($inputs[0][0])->toContain('checked')
        ->and($inputs[0][1])->not->toContain('checked')
        ->and($inputs[0][2])->toContain('checked');
});

it('can render the asterisk without setting required on the inputs')
    ->expect('<x-checkbox.group label="Features" required :options="$options" />')
    ->render(['options' => [['label' => 'Newsletter', 'value' => 'newsletter']]])
    ->toContain('>*<')
    ->not->toContain('required');

it('can render replacing the option body through interact')
    ->expect(<<<'BLADE'
    <x-checkbox.group :options="$options">
        @interact('option', $option)
            <span class="custom">{{ $option['label'] }}::{{ $option['tag'] }}</span>
        @endinteract
    </x-checkbox.group>
    BLADE)
    ->render(['options' => [['label' => 'Newsletter', 'value' => 'newsletter', 'tag' => 'A']]])
    ->toContain('Newsletter::A')
    ->toContain('type="checkbox"');

it('can render omitting the description reference when interact replaces the option body')
    ->expect(<<<'BLADE'
    <x-checkbox.group :options="$options">
        @interact('option', $option)
            <span>{{ $option['label'] }}</span>
        @endinteract
    </x-checkbox.group>
    BLADE)
    ->render(['options' => [['label' => 'Newsletter', 'value' => 'newsletter', 'description' => 'Weekly']]])
    ->not->toContain('aria-describedby');

it('can render naming the inputs as an array')
    ->expect('<x-checkbox.group id="features" :options="$options" />')
    ->render(['options' => [['label' => 'Newsletter', 'value' => 'newsletter']]])
    ->toContain('name="features[]"');

it('can render preserving the name when it is explicitly given')
    ->expect('<x-checkbox.group id="features" name="custom" :options="$options" />')
    ->render(['options' => [['label' => 'Newsletter', 'value' => 'newsletter']]])
    ->toContain('name="custom"')
    ->not->toContain('name="features[]"');

it('cannot render with columns out of range', function () {
    $this->expectException(ViewException::class);
    $this->expectExceptionMessage('The [columns] must be between 1 and 4.');

    expect('<x-checkbox.group :columns="0" :options="$options" />')
        ->render(['options' => [['label' => 'Newsletter', 'value' => 'newsletter']]]);
});

it('cannot render without the label key', function () {
    $this->expectException(ViewException::class);
    $this->expectExceptionMessage('The key [label] is missing in the options array.');

    expect('<x-checkbox.group :options="$options" />')->render(['options' => [['value' => 'newsletter']]]);
});

it('cannot render without the value key', function () {
    $this->expectException(ViewException::class);
    $this->expectExceptionMessage('The key [value] is missing in the options array.');

    expect('<x-checkbox.group :options="$options" />')->render(['options' => [['label' => 'Newsletter']]]);
});

it('cannot render with options that are not arrays', function () {
    $this->expectException(ViewException::class);
    $this->expectExceptionMessage('The [options] must be an array of arrays.');

    expect('<x-checkbox.group :options="$options" />')->render(['options' => ['Newsletter']]);
});

it('hands the seam over to the checked option instead of overlapping borders')
    ->expect('<x-checkbox.group :options="$options" />')
    ->render(['options' => [['label' => 'Newsletter', 'value' => 'newsletter'], ['label' => 'Offers', 'value' => 'offers']]])
    ->toContain('last:border-b has-checked:border-b')
    ->toContainClass('[&:has(:checked)+*]:border-t-0');

it('hands the seam over to the checked option on the inline variant')
    ->expect('<x-checkbox.group inline :options="$options" />')
    ->render(['options' => [['label' => 'Bold', 'value' => 'bold'], ['label' => 'Italic', 'value' => 'italic']]])
    ->toContain('last:border-r has-checked:border-r')
    ->toContainClass('[&:has(:checked)+*]:border-l-0');

it('points the label at the input when an id is given')
    ->expect('<x-checkbox.group id="channels" :options="$options" />')
    ->render(['options' => [['label' => 'Newsletter', 'value' => 'newsletter']]])
    ->toContain('id="channels-0"')
    ->toContain('for="channels-0"');

it('does not point the label at a generated id')
    ->expect('<x-checkbox.group name="features" :options="$options" />')
    ->render(['options' => [['label' => 'Newsletter', 'value' => 'newsletter']]])
    ->toContain('id="features-0"')
    ->not->toContain('for=');
