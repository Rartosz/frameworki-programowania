import { api, flash, formatDate, formatSalary } from '../api';

/** Strona szczegółów oferty: wczytanie + usuwanie z potwierdzeniem. */
export default (id) => ({
    offer: null,
    loading: true,
    error: null,
    confirmDelete: false, // czy okno "Usunąć ofertę?" jest otwarte
    deleting: false,

    formatSalary,
    formatDate,

    async init() {
        try {
            const { ok, status, data } = await api(`/api/offers/${id}`);

            if (status === 404) {
                this.error = 'Nie znaleziono oferty – mogła zostać usunięta.';
            } else if (!ok) {
                throw new Error();
            } else {
                this.offer = data;
            }
        } catch {
            this.error = 'Nie udało się pobrać oferty.';
        } finally {
            this.loading = false;
        }
    },

    async remove() {
        this.deleting = true;

        try {
            const { ok } = await api(`/api/offers/${id}`, { method: 'DELETE' });
            if (!ok) throw new Error();

            flash('Oferta została usunięta.');
            window.location.href = '/';
        } catch {
            this.error = 'Nie udało się usunąć oferty.';
            this.confirmDelete = false;
        } finally {
            this.deleting = false;
        }
    },
});
