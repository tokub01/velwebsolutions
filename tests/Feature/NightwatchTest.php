<?php

/* Laravel Nightwatch gets no IP address, name or e-mail address (privacy policy). */

use App\Models\User;
use Laravel\Nightwatch\Core;
use Laravel\Nightwatch\Records\Request;
use Symfony\Component\HttpFoundation\FileBag;
use Symfony\Component\HttpFoundation\HeaderBag;
use Symfony\Component\HttpFoundation\InputBag;

it('sends Nightwatch neither the name nor the e-mail address of a signed-in account', function () {
    $user = new User(['name' => 'Mira Sol', 'email' => 'mira@example.tld']);

    expect(call_user_func(app(Core::class)->userDetailsResolver, $user))->toBe(['name' => '', 'username' => '']);
});

it('removes the IP address from every request Nightwatch records', function () {
    $request = new Request('GET', 'https://site.tld/', 'home', ['GET'], '', '/', 'Closure',
        '203.0.113.7', 1000, 200, 0, 0, new HeaderBag, new InputBag, new FileBag);

    $callbacks = (new ReflectionProperty(Core::class, 'redactRequestCallbacks'))->getValue(app(Core::class));
    foreach ($callbacks as $callback) {
        $callback($request);
    }

    expect($request->ip)->toBe('');
});
