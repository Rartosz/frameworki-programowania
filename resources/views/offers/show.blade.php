<x-layout title="Szczegóły oferty">
    <section class="section" x-data="offerDetails({{ $id }})">
        <div class="container is-max-tablet">
            <a href="{{ route('home') }}">← Wróć do listy ofert</a>

            <x-loading x-show="loading" text="Ładowanie oferty…" />
            <x-error-message class="mt-4" />

            <template x-if="offer">
                <article class="box mt-4">
                    <span class="tag is-info is-light" x-text="offer.category"></span>
                    <h1 class="title is-3 mt-3 mb-2" x-text="offer.title"></h1>
                    <p class="subtitle is-6 has-text-grey">
                        <span x-text="offer.company"></span> · <span x-text="offer.city"></span>
                    </p>

                    {{-- Najważniejsze informacje w siatce Bulma --}}
                    <div class="columns is-mobile is-multiline">
                        <div class="column is-half-mobile">
                            <p class="heading">Wynagrodzenie</p>
                            <p class="has-text-weight-semibold has-text-success" x-text="formatSalary(offer)"></p>
                        </div>
                        <div class="column is-half-mobile">
                            <p class="heading">Rodzaj umowy</p>
                            <p class="has-text-weight-semibold" x-text="offer.contract_type"></p>
                        </div>
                        <div class="column is-half-mobile">
                            <p class="heading">Data dodania</p>
                            <p class="has-text-weight-semibold" x-text="formatDate(offer.created_at)"></p>
                        </div>
                    </div>

                    <hr>
                    <h2 class="title is-5">Opis stanowiska</h2>
                    <p class="offer-description" x-text="offer.description"></p>
                    <hr>

                    <div class="buttons">
                        <a class="button is-primary" :href="`/oferty/${offer.id}/edycja`">Edytuj</a>
                        <button type="button" class="button is-danger is-outlined" @click="confirmDelete = true">Usuń</button>
                    </div>
                </article>
            </template>

            {{-- Potwierdzenie przed usunięciem (modal Bulma) --}}
            <div class="modal" :class="{ 'is-active': confirmDelete }" role="dialog" aria-modal="true">
                <div class="modal-background" @click="confirmDelete = false"></div>
                <div class="modal-card">
                    <header class="modal-card-head">
                        <p class="modal-card-title">Usunąć ofertę?</p>
                        <button class="delete" aria-label="Zamknij" @click="confirmDelete = false"></button>
                    </header>
                    <section class="modal-card-body">
                        Oferta „<strong x-text="offer?.title"></strong>” zostanie trwale usunięta.
                    </section>
                    <footer class="modal-card-foot">
                        <div class="buttons">
                            <button type="button" class="button is-danger" :class="{ 'is-loading': deleting }" @click="remove">Tak, usuń</button>
                            <button type="button" class="button" @click="confirmDelete = false">Anuluj</button>
                        </div>
                    </footer>
                </div>
            </div>
        </div>
    </section>
</x-layout>
