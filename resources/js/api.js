/**
 * Wywołanie naszego API REST. Zwraca { ok, status, data }.
 * Błąd sieci (np. serwer wyłączony) rzuca wyjątek – łapiemy go w komponentach.
 */
export async function api(url, options = {}) {
    const response = await fetch(url, {
        headers: {
            Accept: 'application/json',
            'Content-Type': 'application/json',
        },
        ...options,
    });

    const data = response.status === 204 ? null : await response.json();

    return { ok: response.ok, status: response.status, data };
}

/** "7 000 – 9 000 zł" / "od 7 000 zł" / "do uzgodnienia" */
export function formatSalary(offer) {
    const pln = (n) => n.toLocaleString('pl-PL');

    if (offer.salary_min && offer.salary_max) return `${pln(offer.salary_min)} – ${pln(offer.salary_max)} zł`;
    if (offer.salary_min) return `od ${pln(offer.salary_min)} zł`;
    if (offer.salary_max) return `do ${pln(offer.salary_max)} zł`;

    return 'Wynagrodzenie do uzgodnienia';
}

/** "2026-12-11T10:00:00Z" -> "11.12.2026" */
export function formatDate(iso) {
    return new Date(iso).toLocaleDateString('pl-PL');
}

/** Komunikat, który pokaże się na następnej stronie (np. po przekierowaniu). */
export function flash(message) {
    sessionStorage.setItem('flash', message);
}
