<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Oferta pracy – główny zasób aplikacji (CRUD).
 */
class Offer extends Model
{
    use HasFactory;

    /** Dozwolone wartości pól wyboru – używane w walidacji i w formularzu. */
    public const CITIES = [
        'Warszawa', 'Kraków', 'Poznań', 'Wrocław', 'Gdańsk',
        'Łódź', 'Lublin', 'Białystok', 'Kielce', 'Zdalnie',
    ];

    public const CATEGORIES = [
        'Analityk / Laboratorium', 'Biotechnolog', 'Bioinformatyk', 'Mikrobiolog',
        'Diagnosta laboratoryjny', 'Chemik', 'Kontrola jakości',
    ];

    public const CONTRACT_TYPES = ['Umowa o pracę', 'B2B', 'Umowa zlecenie', 'Staż'];

    /** Pola, które wolno ustawić masowo (np. Offer::create($dane)). */
    protected $fillable = [
        'title', 'company', 'city', 'category', 'contract_type',
        'salary_min', 'salary_max', 'description',
    ];

    protected function casts(): array
    {
        return [
            'salary_min' => 'integer',
            'salary_max' => 'integer',
        ];
    }
}
