<?php

use App\Models\User;
use App\Notifications\EmailChanged;
use Illuminate\Support\Facades\Notification;

it('requires authentication', function () {
  $this->get(route('profile.edit'))->assertRedirect('/login');
});

it('notifies the original email if the user has changed', function () {
  $user = User::factory()->create();
  $this->actingAs($user);
  Notification::fake(); // Esto va ANTES de la acción para que capture la notificación

  $originalEmail = $user->email;
  $newEmail = 'new_Pest_' . $originalEmail; // Un email que cambia

  // Usa el método HTTP correcto (POST, PUT, o PATCH)
  $response = $this->patch(route('profile.update'), [ // O $this->put(...)
    'name' => 'Nuevo Nombre para Test',
    'email' => $newEmail,
  ]);

  // Afirmar la redirección y el mensaje en la sesión
  $response->assertRedirect(route('profile.edit'));


  // Refrescar el usuario y verificar la BD
  $user->refresh();
  expect($user->email)->toBe($newEmail);

  Notification::assertSentOnDemand(EmailChanged::class, function ($notification, $channels, $notifiable) use ($originalEmail, $newEmail, $user) {
    // ... aserciones para la notificación ...
    return $notifiable === $originalEmail; // El notifiable es el email string
  });
  Notification::assertCount(1);
});
