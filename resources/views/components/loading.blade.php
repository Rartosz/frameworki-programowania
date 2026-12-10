@props(['text' => 'Ładowanie…'])

{{-- Komunikat w trakcie pobierania danych z API --}}
<div {{ $attributes->merge(['class' => 'loading-box']) }} role="status">
    <progress class="progress is-small is-primary" max="100"></progress>
    <p class="has-text-grey">{{ $text }}</p>
</div>
