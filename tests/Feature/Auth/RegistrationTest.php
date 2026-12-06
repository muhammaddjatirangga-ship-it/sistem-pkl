<?php

test('self registration is disabled because accounts are managed by admin', function () {
    $this->get('/register')->assertNotFound();

    $this->post('/register', [
        'name' => 'Test User',
        'username' => 'test-user',
        'password' => 'password',
        'password_confirmation' => 'password',
    ])->assertNotFound();
});
