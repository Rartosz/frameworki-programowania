<?php

use App\Models\Offer;

/** Poprawne dane oferty; $zmiany pozwala nadpisać wybrane pola. */
function poprawnaOferta(array $zmiany = []): array
{
    return array_merge([
        'title' => 'Analityk laboratoryjny',
        'company' => 'BioNova Sp. z o.o.',
        'city' => 'Warszawa',
        'category' => 'Analityk / Laboratorium',
        'contract_type' => 'Umowa o pracę',
        'salary_min' => 7000,
        'salary_max' => 9000,
        'description' => 'Wykonywanie analiz fizykochemicznych zgodnie z GLP.',
    ], $zmiany);
}

it('zwraca listę ofert', function () {
    Offer::factory()->count(3)->create();

    $this->getJson('/api/offers')
        ->assertOk()
        ->assertJsonCount(3, 'data');
});

it('filtruje oferty po mieście i wyszukiwanej frazie', function () {
    Offer::factory()->create(['title' => 'Bioinformatyk', 'city' => 'Kraków']);
    Offer::factory()->create(['title' => 'Bioinformatyk', 'city' => 'Gdańsk']);
    Offer::factory()->create(['title' => 'Chemik', 'city' => 'Kraków']);

    $this->getJson('/api/offers?q=Bioinf&city=Kraków')
        ->assertOk()
        ->assertJsonCount(1, 'data')
        ->assertJsonPath('data.0.city', 'Kraków');
});

it('zwraca pojedynczą ofertę', function () {
    $offer = Offer::factory()->create();

    $this->getJson("/api/offers/{$offer->id}")
        ->assertOk()
        ->assertJsonPath('title', $offer->title);
});

it('zwraca 404 dla nieistniejącej oferty', function () {
    $this->getJson('/api/offers/999')
        ->assertNotFound()
        ->assertJsonPath('message', 'Nie znaleziono zasobu.');
});

it('dodaje nową ofertę', function () {
    $this->postJson('/api/offers', poprawnaOferta())
        ->assertCreated()
        ->assertJsonPath('title', 'Analityk laboratoryjny');

    expect(Offer::count())->toBe(1);
});

it('odrzuca ofertę z niepoprawnymi danymi (400)', function () {
    $this->postJson('/api/offers', poprawnaOferta([
        'title' => '',          // puste
        'city' => 'Paryż',      // spoza listy
        'salary_min' => 9000,
        'salary_max' => 5000,   // mniej niż "od"
    ]))
        ->assertStatus(400)
        ->assertJsonValidationErrors(['title', 'city', 'salary_max'])
        ->assertJsonPath('errors.title.0', 'Pole „tytuł” jest wymagane.');

    expect(Offer::count())->toBe(0);
});

it('edytuje ofertę', function () {
    $offer = Offer::factory()->create();

    $this->putJson("/api/offers/{$offer->id}", poprawnaOferta(['title' => 'Starszy analityk']))
        ->assertOk()
        ->assertJsonPath('title', 'Starszy analityk');

    expect($offer->fresh()->title)->toBe('Starszy analityk');
});

it('usuwa ofertę', function () {
    $offer = Offer::factory()->create();

    $this->deleteJson("/api/offers/{$offer->id}")->assertNoContent();

    $this->assertModelMissing($offer);
});
