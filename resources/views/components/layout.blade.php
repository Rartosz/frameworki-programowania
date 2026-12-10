@props(['title' => null])

<!DOCTYPE html>
<html lang="pl" data-theme="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ? $title.' | ' : '' }}{{ config('app.name') }}</title>
    <link rel="icon" type="image/png" href="{{ asset('images/labratsjobs-icon.png') }}">
    @fonts
    @vite(['resources/scss/app.scss', 'resources/js/app.js'])
</head>
<body>
    {{-- Nawigacja: na telefonie menu rozwija "hamburger" (Alpine.js) --}}
    <nav class="navbar" x-data="{ open: false }" aria-label="Główna nawigacja">
        <div class="container">
            <div class="navbar-brand">
                <a class="navbar-item brand-logo" href="{{ route('home') }}">
                    <img src="{{ asset('images/labratsjobs-logo.jpeg') }}" alt="{{ config('app.name') }}" width="154" height="44">
                </a>
                <a role="button" class="navbar-burger" :class="{ 'is-active': open }" @click="open = !open"
                   aria-label="Menu" :aria-expanded="open">
                    <span aria-hidden="true"></span>
                    <span aria-hidden="true"></span>
                    <span aria-hidden="true"></span>
                    <span aria-hidden="true"></span>
                </a>
            </div>

            <div class="navbar-menu" :class="{ 'is-active': open }">
                <div class="navbar-start">
                    <a class="navbar-item" href="{{ route('home') }}">Oferty pracy</a>
                </div>
                <div class="navbar-end">
                    <div class="navbar-item">
                        <a class="button is-success is-rounded" href="{{ route('offers.create') }}">Dodaj ofertę</a>
                    </div>
                </div>
            </div>
        </div>
    </nav>

    <main>
        {{ $slot }}
    </main>

    <footer class="footer">
        <div class="container has-text-centered">
            <p><strong>{{ config('app.name') }}</strong> – oferty pracy w branży life science.</p>
            <p class="is-size-7">Projekt zaliczeniowy: Laravel + Bulma + Pest</p>
        </div>
    </footer>

    <x-toast />
</body>
</html>
