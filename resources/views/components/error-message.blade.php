{{-- Komunikat błędu – wyświetla się, gdy w komponencie Alpine ustawiono zmienną "error" --}}
<div {{ $attributes->merge(['class' => 'notification is-danger is-light']) }} x-show="error" x-cloak role="alert">
    <span x-text="error"></span>
</div>
