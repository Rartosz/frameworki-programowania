import { api, flash } from '../api';

const emptyForm = {
    title: '',
    company: '',
    city: '',
    category: '',
    contract_type: '',
    salary_min: '',
    salary_max: '',
    description: '',
};

/** Formularz dodawania (id = null) i edycji (id = numer oferty). */
export default (id = null) => ({
    form: { ...emptyForm },
    errors: {}, // { pole: 'komunikat' } – wyświetlane pod polami
    isEdit: id !== null,
    loading: id !== null, // w trybie edycji najpierw wczytujemy ofertę
    saving: false,
    error: null,

    async init() {
        if (!this.isEdit) return;

        try {
            const { ok, data } = await api(`/api/offers/${id}`);
            if (!ok) throw new Error();

            for (const key in emptyForm) {
                this.form[key] = data[key] ?? '';
            }
        } catch {
            this.error = 'Nie udało się wczytać oferty do edycji.';
        } finally {
            this.loading = false;
        }
    },

    /** Walidacja w przeglądarce – te same zasady co w OfferRequest na serwerze. */
    validate() {
        const f = this.form;
        const e = {};

        if (f.title.trim().length < 3) e.title = 'Tytuł musi mieć co najmniej 3 znaki.';
        if (f.company.trim().length < 2) e.company = 'Podaj nazwę firmy (co najmniej 2 znaki).';
        if (!f.city) e.city = 'Wybierz miasto.';
        if (!f.category) e.category = 'Wybierz kategorię.';
        if (!f.contract_type) e.contract_type = 'Wybierz rodzaj umowy.';
        if (f.salary_min !== '' && Number(f.salary_min) < 0) e.salary_min = 'Wynagrodzenie nie może być ujemne.';
        if (f.salary_max !== '' && Number(f.salary_max) < 0) e.salary_max = 'Wynagrodzenie nie może być ujemne.';
        if (f.salary_min !== '' && f.salary_max !== '' && Number(f.salary_max) < Number(f.salary_min)) {
            e.salary_max = 'Górna granica nie może być niższa niż dolna.';
        }
        if (f.description.trim().length < 20) e.description = 'Opis musi mieć co najmniej 20 znaków.';

        this.errors = e;
        return Object.keys(e).length === 0;
    },

    async submit() {
        if (!this.validate()) return; // blokada wysłania niepoprawnych danych

        this.saving = true;
        this.error = null;

        try {
            const { ok, status, data } = await api(this.isEdit ? `/api/offers/${id}` : '/api/offers', {
                method: this.isEdit ? 'PUT' : 'POST',
                body: JSON.stringify({
                    ...this.form,
                    // puste pole wynagrodzenia = brak wartości
                    salary_min: this.form.salary_min === '' ? null : Number(this.form.salary_min),
                    salary_max: this.form.salary_max === '' ? null : Number(this.form.salary_max),
                }),
            });

            if (status === 400) {
                // Serwer odrzucił dane – pokazujemy jego komunikaty pod polami
                this.errors = Object.fromEntries(
                    Object.entries(data.errors).map(([field, messages]) => [field, messages[0]]),
                );
                return;
            }
            if (!ok) throw new Error();

            flash(this.isEdit ? 'Zmiany zostały zapisane.' : 'Oferta została dodana.');
            window.location.href = `/oferty/${data.id}`;
        } catch {
            this.error = 'Nie udało się zapisać oferty. Spróbuj ponownie.';
        } finally {
            this.saving = false;
        }
    },
});
