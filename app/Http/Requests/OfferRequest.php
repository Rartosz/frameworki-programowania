<?php

namespace App\Http\Requests;

use App\Models\Offer;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Walidacja danych oferty po stronie serwera (POST i PUT).
 * Działa niezależnie od walidacji w formularzu – API może wywołać każdy.
 */
class OfferRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // na razie bez logowania – każdy może zapisywać
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'min:3', 'max:120'],
            'company' => ['required', 'string', 'min:2', 'max:120'],
            'city' => ['required', Rule::in(Offer::CITIES)],
            'category' => ['required', Rule::in(Offer::CATEGORIES)],
            'contract_type' => ['required', Rule::in(Offer::CONTRACT_TYPES)],
            'salary_min' => ['nullable', 'integer', 'min:0', 'max:100000'],
            'salary_max' => [
                'nullable', 'integer', 'min:0', 'max:100000',
                // "do" nie może być mniejsze niż "od" – sprawdzamy tylko, gdy podano "od"
                Rule::when($this->filled('salary_min'), 'gte:salary_min'),
            ],
            'description' => ['required', 'string', 'min:20', 'max:5000'],
        ];
    }

    /** Czytelne komunikaty błędów po polsku. */
    public function messages(): array
    {
        return [
            'required' => 'Pole „:attribute” jest wymagane.',
            'string' => 'Pole „:attribute” musi być tekstem.',
            'integer' => 'Pole „:attribute” musi być liczbą całkowitą.',
            'in' => 'Wybierz wartość z listy w polu „:attribute”.',
            'title.min' => 'Tytuł musi mieć co najmniej 3 znaki.',
            'title.max' => 'Tytuł może mieć maksymalnie 120 znaków.',
            'company.min' => 'Nazwa firmy musi mieć co najmniej 2 znaki.',
            'company.max' => 'Nazwa firmy może mieć maksymalnie 120 znaków.',
            'salary_min.min' => 'Wynagrodzenie nie może być ujemne.',
            'salary_max.min' => 'Wynagrodzenie nie może być ujemne.',
            'salary_min.max' => 'Wynagrodzenie może wynosić maksymalnie 100 000 zł.',
            'salary_max.max' => 'Wynagrodzenie może wynosić maksymalnie 100 000 zł.',
            'salary_max.gte' => 'Górna granica wynagrodzenia nie może być niższa niż dolna.',
            'description.min' => 'Opis musi mieć co najmniej 20 znaków.',
            'description.max' => 'Opis może mieć maksymalnie 5000 znaków.',
        ];
    }

    /** Polskie nazwy pól używane w :attribute. */
    public function attributes(): array
    {
        return [
            'title' => 'tytuł',
            'company' => 'firma',
            'city' => 'miasto',
            'category' => 'kategoria',
            'contract_type' => 'rodzaj umowy',
            'salary_min' => 'wynagrodzenie od',
            'salary_max' => 'wynagrodzenie do',
            'description' => 'opis',
        ];
    }
}
