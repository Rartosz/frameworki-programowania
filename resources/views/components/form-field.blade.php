@props(['label', 'name'])

{{-- Pole formularza Bulma: etykieta + kontrolka (slot) + komunikat błędu z Alpine (errors.nazwa) --}}
<div class="field">
    <label class="label" for="{{ $name }}">{{ $label }}</label>
    <div class="control">
        {{ $slot }}
    </div>
    <p class="help is-danger" x-show="errors.{{ $name }}" x-text="errors.{{ $name }}" x-cloak></p>
</div>
