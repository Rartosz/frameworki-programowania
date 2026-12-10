{{-- Karta oferty na liście. Używana wewnątrz <template x-for="offer in offers"> --}}
<a class="offer-card" :href="`/oferty/${offer.id}`">
    <div class="columns is-mobile is-multiline is-vcentered">
        <div class="column is-12-mobile">
            <p class="offer-title" x-text="offer.title"></p>
            <p class="offer-meta">
                <span x-text="offer.company"></span> ·
                <span x-text="offer.city"></span> ·
                <span x-text="offer.contract_type"></span>
            </p>
            <span class="tag is-info is-light mt-2" x-text="offer.category"></span>
        </div>
        <div class="column is-narrow has-text-right-tablet">
            <p class="offer-salary" x-text="formatSalary(offer)"></p>
            <p class="offer-meta" x-text="'Dodano ' + formatDate(offer.created_at)"></p>
        </div>
    </div>
</a>
