@php
    $customization = $classes();
@endphp

<div>
    <div class="{{ $customization['wrapper.first'] }}">
        <label @if ($id) for="{{ $id }}" @endif @class([$customization['label.wrapper'], $customization['locked.wrapper'] => $locked])>
            <div @class($customization['wrapper.second.'.$alignment])>
                @if ($label && $position === 'left')
                    <span @class([$customization['label.text'], $customization['label.error'] => $error, $customization['locked.text'] => $locked, $customization['label.spacing.left']])>
                    {!! $word !!}
                    @if ($asterisk)
                        <span class="{{ $customization['label.asterisk'] }}">*</span>
                    @endif
                </span>
                @endif
                {!! $slot !!}
                @if ($label && $position === 'right')
                    <span @class([$customization['label.text'], $customization['label.error'] => $error, $customization['locked.text'] => $locked, $customization['label.spacing.right']])>
                    {!! $word !!}
                    @if ($asterisk)
                        <span class="{{ $customization['label.asterisk'] }}">*</span>
                    @endif
                </span>
                @endif
            </div>
        </label>
    </div>
    @if ($property && !$invalidate)
        <x-dynamic-component :component="TallStackUi::prefix('error')" scope="wrapper.radio.error" :$property />
    @endif
</div>
