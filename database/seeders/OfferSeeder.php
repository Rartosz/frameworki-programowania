<?php

namespace Database\Seeders;

use App\Models\Offer;
use Illuminate\Database\Seeder;

/**
 * Przykładowe oferty do demonstracji (firmy są fikcyjne).
 */
class OfferSeeder extends Seeder
{
    public function run(): void
    {
        $offers = [
            ['Analityk laboratoryjny', 'BioNova Sp. z o.o.', 'Warszawa', 'Analityk / Laboratorium', 'Umowa o pracę', 7500, 9500,
                'Wykonywanie analiz fizykochemicznych próbek zgodnie z procedurami GLP. Obsługa HPLC i GC, prowadzenie dokumentacji badań. Mile widziane doświadczenie w laboratorium akredytowanym.'],
            ['Młodszy biotechnolog', 'GenoTech Lab', 'Kraków', 'Biotechnolog', 'Umowa o pracę', 6500, 8000,
                'Udział w projektach badawczych z zakresu hodowli komórkowych i biologii molekularnej. Izolacja DNA/RNA, PCR, Western blot. Idealne stanowisko dla absolwentów biotechnologii.'],
            ['Bioinformatyk', 'BioData Solutions', 'Zdalnie', 'Bioinformatyk', 'B2B', 14000, 19000,
                'Analiza danych NGS (RNA-seq, WGS), budowa pipeline\'ów w Nextflow, praca z Pythonem i R. Współpraca z zespołem laboratoryjnym przy interpretacji wyników.'],
            ['Diagnosta laboratoryjny', 'LabMed Diagnostyka', 'Poznań', 'Diagnosta laboratoryjny', 'Umowa o pracę', 8000, 10000,
                'Wykonywanie badań hematologicznych, biochemicznych i immunochemicznych. Autoryzacja wyników. Wymagane prawo wykonywania zawodu diagnosty laboratoryjnego.'],
            ['Mikrobiolog', 'AquaTest Laboratorium', 'Gdańsk', 'Mikrobiolog', 'Umowa o pracę', 7000, 8500,
                'Badania mikrobiologiczne wody i żywności metodami posiewowymi. Przygotowanie podłoży, identyfikacja drobnoustrojów, udział w audytach.'],
            ['Specjalista ds. kontroli jakości', 'Celltis Pharma', 'Łódź', 'Kontrola jakości', 'Umowa o pracę', 9000, 11500,
                'Kontrola jakości surowców i produktów leczniczych zgodnie z GMP. Przegląd dokumentacji serii, udział w walidacji metod analitycznych.'],
            ['Chemik analityk', 'Enzymix S.A.', 'Wrocław', 'Chemik', 'Umowa o pracę', 7500, 9000,
                'Opracowywanie i walidacja metod analitycznych. Analizy spektroskopowe (UV-Vis, FTIR) i chromatograficzne. Znajomość języka angielskiego w stopniu dobrym.'],
            ['Stażysta w laboratorium biotechnologicznym', 'VitaGen', 'Lublin', 'Biotechnolog', 'Staż', 4500, 5000,
                'Trzymiesięczny płatny staż w laboratorium R&D. Nauka technik hodowli mikroorganizmów i oczyszczania białek pod okiem doświadczonego opiekuna.'],
            ['Technik laboratorium mikrobiologicznego', 'MikroBio Analityka', 'Białystok', 'Mikrobiolog', 'Umowa zlecenie', 5000, 6000,
                'Przygotowanie próbek do badań, prowadzenie hodowli, dbanie o porządek i sterylność w laboratorium. Praca zmianowa.'],
            ['Starszy analityk QC', 'PharmaQ', 'Warszawa', 'Kontrola jakości', 'B2B', 13000, 16000,
                'Prowadzenie badań stabilności, rozwiązywanie odchyleń (OOS/OOT), szkolenie młodszych analityków. Wymagane min. 4 lata doświadczenia w QC.'],
            ['Asystent w laboratorium analitycznym', 'Instytut Badań Środowiska (fikcyjny)', 'Kielce', 'Analityk / Laboratorium', 'Umowa o pracę', 5500, 6500,
                'Wsparcie zespołu w codziennej pracy laboratorium: przygotowanie odczynników, ważenie próbek, prowadzenie rejestrów. Dobre miejsce na start kariery.'],
            ['Specjalista ds. biologii molekularnej', 'GenoTech Lab', 'Kraków', 'Biotechnolog', 'Umowa o pracę', 10000, 13000,
                'Projektowanie eksperymentów qPCR i klonowania, optymalizacja protokołów, raportowanie wyników. Doświadczenie z CRISPR będzie dodatkowym atutem.'],
        ];

        foreach ($offers as [$title, $company, $city, $category, $contract, $min, $max, $description]) {
            Offer::create([
                'title' => $title,
                'company' => $company,
                'city' => $city,
                'category' => $category,
                'contract_type' => $contract,
                'salary_min' => $min,
                'salary_max' => $max,
                'description' => $description,
            ]);
        }
    }
}
