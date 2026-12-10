<x-layout title="Oferty pracy">
    <div x-data="offerList">

        {{-- Nagłówek z wyszukiwarką --}}
        <section class="hero is-lab">
            <div class="hero-body">
                <div class="container">
                    <h1 class="title is-2 is-size-3-mobile">Oferty pracy w laboratorium i biotechnologii</h1>
                    <p class="subtitle">Analityka, mikrobiologia, diagnostyka i kontrola jakości – ogłoszenia z całej Polski.</p>

                    <form class="search-box" @submit.prevent="search" role="search">
                        <div class="columns is-variable is-2">
                            <div class="column is-6">
                                <input class="input is-medium" type="search" x-model="filters.q"
                                       placeholder="Tytuł, słowo kluczowe, firma" aria-label="Szukana fraza">
                            </div>
                            <div class="column is-4">
                                <div class="select is-medium is-fullwidth">
                                    <select x-model="filters.city" aria-label="Lokalizacja">
                                        <option value="">Wszystkie lokalizacje</option>
                                        @foreach (\App\Models\Offer::CITIES as $city)
                                            <option>{{ $city }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="column is-2">
                                <button class="button is-primary is-medium is-fullwidth" type="submit">Szukaj</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </section>

        {{-- Lista ofert --}}
        <section class="section">
            <div class="container">
                <h2 class="title is-4 mb-2">Najnowsze oferty pracy</h2>
                <p class="has-text-grey mb-4" x-show="!loading && !error" x-cloak>
                    Znaleziono ofert: <strong x-text="total"></strong>
                </p>

                <div class="category-chips mb-5">
                    <button type="button" class="button is-small" @click="setCategory('')"
                            :class="filters.category === '' ? 'is-primary' : 'is-light'">Wszystkie</button>
                    @foreach (\App\Models\Offer::CATEGORIES as $category)
                        <button type="button" class="button is-small" @click="setCategory(@js($category))"
                                :class="filters.category === @js($category) ? 'is-primary' : 'is-light'">{{ $category }}</button>
                    @endforeach
                </div>

                <x-loading x-show="loading" text="Ładowanie ofert…" />
                <x-error-message />

                <div x-show="!loading && !error" x-cloak>
                    <p class="notification is-light" x-show="offers.length === 0">
                        Brak ofert spełniających kryteria. Zmień filtry albo
                        <a href="{{ route('offers.create') }}">dodaj pierwszą ofertę</a>.
                    </p>

                    <div class="offer-list">
                        <template x-for="offer in offers" :key="offer.id">
                            <x-offer-card />
                        </template>
                    </div>

                    <nav class="pagination is-centered mt-5" aria-label="Stronicowanie" x-show="lastPage > 1">
                        <button class="pagination-previous" :disabled="page <= 1" @click="load(page - 1)">Poprzednia</button>
                        <button class="pagination-next" :disabled="page >= lastPage" @click="load(page + 1)">Następna</button>
                        <ul class="pagination-list">
                            <li><span class="pagination-link is-current" x-text="`Strona ${page} z ${lastPage}`"></span></li>
                        </ul>
                    </nav>
                </div>
            </div>
        </section>
    </div>
</x-layout>
