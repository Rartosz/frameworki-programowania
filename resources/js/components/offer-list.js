import { api, formatDate, formatSalary } from '../api';

/** Strona główna: lista ofert z wyszukiwaniem, filtrami i stronicowaniem. */
export default () => ({
    offers: [],
    filters: { q: '', city: '', category: '' },
    page: 1,
    lastPage: 1,
    total: 0,
    loading: true,
    error: null,

    formatSalary,
    formatDate,

    init() {
        this.load();
    },

    async load(page = 1) {
        this.loading = true;
        this.error = null;

        try {
            const params = new URLSearchParams({ ...this.filters, page });
            const { ok, data } = await api(`/api/offers?${params}`);
            if (!ok) throw new Error();

            this.offers = data.data;
            this.page = data.current_page;
            this.lastPage = data.last_page;
            this.total = data.total;
        } catch {
            this.error = 'Nie udało się pobrać ofert. Odśwież stronę i spróbuj ponownie.';
        } finally {
            this.loading = false;
        }
    },

    search() {
        this.load(1);
    },

    setCategory(category) {
        this.filters.category = category;
        this.load(1);
    },
});
