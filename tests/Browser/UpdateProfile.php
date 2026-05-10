<?php

use App\Models\User;
use App\Notifications\EmailChanged;

it('notifies the original email if the user has changed', function () {
  $user = User::factory()->create();
  $this->actingAs($user);
  Notification::fake();

  visit(route('profile.edit'))
  ->assertValue('name', $user->name)
    ->fill('email', $user->email)
    ->click('Update Account')
    ->assertSee('Profile updated');

  Notification::assertSentOnDemand( EmailChanged::class);
});
