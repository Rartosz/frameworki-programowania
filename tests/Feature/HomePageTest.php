<?php

it('wyświetla stronę główną', function () {
    $this->get('/')->assertOk();
});
