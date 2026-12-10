@php($isEdit = isset($id))

<x-layout :title="$isEdit ? 'Edycja oferty' : 'Nowa oferta'">
    <section class="section" x-data="offerForm({{ $isEdit ? $id : 'null' }})">
        <div class="container is-max-tablet">
            <h1 class="title is-3">{{ $isEdit ? 'Edytuj ofertę' : 'Dodaj ofertę pracy' }}</h1>

            <x-loading x-show="loading" text="Wczytywanie oferty…" />
            <x-error-message />

            {{-- novalidate: komunikaty pokazujemy sami pod polami, zamiast dymków przeglądarki --}}
            <form class="box" x-show="!loading" @submit.prevent="submit" novalidate>
                <x-form-field label="Stanowisko" name="title">
                    <input id="title" class="input" :class="{ 'is-danger': errors.title }" type="text"
                           x-model="form.title" maxlength="120" placeholder="np. Analityk laboratoryjny">
                </x-form-field>

                <x-form-field label="Firma" name="company">
                    <input id="company" class="input" :class="{ 'is-danger': errors.company }" type="text"
                           x-model="form.company" maxlength="120" placeholder="np. BioNova Sp. z o.o.">
                </x-form-field>

                <div class="columns">
                    <div class="column">
                        <x-form-field label="Miasto" name="city">
                            <div class="select is-fullwidth" :class="{ 'is-danger': errors.city }">
                                <select id="city" x-model="form.city">
                                    <option value="">Wybierz…</option>
                                    @foreach (\App\Models\Offer::CITIES as $city)
                                        <option>{{ $city }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </x-form-field>
                    </div>
                    <div class="column">
                        <x-form-field label="Kategoria" name="category">
                            <div class="select is-fullwidth" :class="{ 'is-danger': errors.category }">
                                <select id="category" x-model="form.category">
                                    <option value="">Wybierz…</option>
                                    @foreach (\App\Models\Offer::CATEGORIES as $category)
                                        <option>{{ $category }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </x-form-field>
                    </div>
                    <div class="column">
                        <x-form-field label="Rodzaj umowy" name="contract_type">
                            <div class="select is-fullwidth" :class="{ 'is-danger': errors.contract_type }">
                                <select id="contract_type" x-model="form.contract_type">
                                    <option value="">Wybierz…</option>
                                    @foreach (\App\Models\Offer::CONTRACT_TYPES as $type)
                                        <option>{{ $type }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </x-form-field>
                    </div>
                </div>

                <div class="columns">
                    <div class="column">
                        <x-form-field label="Wynagrodzenie od (zł brutto)" name="salary_min">
                            <input id="salary_min" class="input" :class="{ 'is-danger': errors.salary_min }"
                                   type="number" min="0" step="100" x-model="form.salary_min" placeholder="opcjonalnie">
                        </x-form-field>
                    </div>
                    <div class="column">
                        <x-form-field label="Wynagrodzenie do (zł brutto)" name="salary_max">
                            <input id="salary_max" class="input" :class="{ 'is-danger': errors.salary_max }"
                                   type="number" min="0" step="100" x-model="form.salary_max" placeholder="opcjonalnie">
                        </x-form-field>
                    </div>
                </div>

                <x-form-field label="Opis stanowiska" name="description">
                    <textarea id="description" class="textarea" :class="{ 'is-danger': errors.description }"
                              rows="6" x-model="form.description" maxlength="5000"
                              placeholder="Zakres obowiązków, wymagania, oferujemy…"></textarea>
                </x-form-field>

                <div class="buttons mt-5">
                    <button type="submit" class="button is-success" :class="{ 'is-loading': saving }">
                        {{ $isEdit ? 'Zapisz zmiany' : 'Dodaj ofertę' }}
                    </button>
                    <a class="button is-light" href="{{ $isEdit ? route('offers.show', $id) : route('home') }}">Anuluj</a>
                </div>
            </form>
        </div>
    </section>
</x-layout>
