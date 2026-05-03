<?php

test('register a user', function () {
   visit('/register')
       ->fill('name','John Doe')
       ->fill('email', 'email@testmail.com')
       ->fill('password', 'password')
       ->click('Create Account')
   ->assertPathIs('/');

   $this->assertAuthenticated();

   expect(Auth::user())->toMatchArray([
       'name' => 'John Doe',
       'email'=>'email@testmail.com'
   ]);
});

    test('requieres a validate email', function () {
        visit('/register')
            ->fill('name','John Doe')
            ->fill('email', 'email-testmail.com')
            ->fill('password', 'password')
            ->click('Create Account')
            ->assertPathIs('/register');


    });
