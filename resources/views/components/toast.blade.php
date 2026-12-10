{{-- Powiadomienie o powodzeniu operacji (np. "Oferta została dodana.") --}}
<div x-data="toast" x-show="message" x-transition x-cloak class="notification is-success toast" role="status">
    <button class="delete" @click="message = null" aria-label="Zamknij"></button>
    <span x-text="message"></span>
</div>
