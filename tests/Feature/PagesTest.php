<?php

// Strony nie potrzebują zbudowanych plików CSS/JS, żeby się wyrenderować
beforeEach(fn () => $this->withoutVite());

it('wyświetla stronę główną z wyszukiwarką', function () {
    $this->get('/')
        ->assertOk()
        ->assertSee('Oferty pracy w laboratorium i biotechnologii');
});

it('wyświetla formularz dodawania oferty', function () {
    $this->get('/oferty/nowa')
        ->assertOk()
        ->assertSee('Dodaj ofertę pracy');
});

it('wyświetla stronę szczegółów i edycji oferty', function () {
    $this->get('/oferty/1')->assertOk();
    $this->get('/oferty/1/edycja')->assertOk()->assertSee('Edytuj ofertę');
});

it('zwraca 404 dla niepoprawnego adresu oferty', function () {
    $this->get('/oferty/abc')->assertNotFound();
});
