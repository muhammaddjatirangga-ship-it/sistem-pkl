<?php

test('password reset routes are not available', function () {
    $this->get('/forgot-password')->assertNotFound();

    $this->post('/forgot-password', [
        'email' => 'test@example.com',
    ])->assertNotFound();

    $this->get('/reset-password/dummy-token')->assertNotFound();
});
