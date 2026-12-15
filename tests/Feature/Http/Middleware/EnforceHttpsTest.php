<?php

beforeEach(function () {
    config(['app.force_https' => true]);
});

it('redirects insecure GET requests to https with a 301', function () {
    $response = $this->get('http://localhost/dashboard?page=2');

    $response->assertMovedPermanently();
    $response->assertRedirect('https://localhost/dashboard?page=2');
});

it('redirects insecure POST requests to https with a 308 to preserve the method', function () {
    $response = $this->post('http://localhost/login');

    $response->assertStatus(308);
    $response->assertRedirect('https://localhost/login');
});

it('adds an HSTS header to secure responses', function () {
    $response = $this->get('https://localhost/');

    $response->assertOk();
    $response->assertHeader('Strict-Transport-Security', 'max-age=31536000');
});

it('does not redirect or add an HSTS header when disabled', function () {
    config(['app.force_https' => false]);

    $response = $this->get('http://localhost/');

    $response->assertOk();
    $response->assertHeaderMissing('Strict-Transport-Security');
});

it('does not redirect requests forwarded as https by a trusted proxy', function () {
    $response = $this->withServerVariables(['REMOTE_ADDR' => '172.18.0.5'])
        ->withHeader('X-Forwarded-Proto', 'https')
        ->get('http://localhost/');

    $response->assertOk();
    $response->assertHeader('Strict-Transport-Security', 'max-age=31536000');
});

it('redirects requests claiming https from an untrusted address', function () {
    $response = $this->withServerVariables(['REMOTE_ADDR' => '203.0.113.10'])
        ->withHeader('X-Forwarded-Proto', 'https')
        ->get('http://localhost/dashboard');

    $response->assertMovedPermanently();
    $response->assertRedirect('https://localhost/dashboard');
});
