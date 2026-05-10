<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class ProfileController extends Controller
{

  public function edit(User $user)
  {
    $user = Auth::user();
    return view('profile.edit', compact('user'));

  }

  public function update( Request $request)
  {
     $user = Auth::user();

     $request->validate([
       'name' => ['required', 'string', 'max:255'],
       'email' => ['required', 'string', 'email', 'max:255',
         Rule::unique('users', 'email')->ignore($user->id)],
       'password' => ['nullable', Password::defaults()],
     ]);

     $user->update([
       'name' => $request->name,
       'email' => $request->email,
       'password' => $request->password ? $request->password : $user->password,
     ]);
     return to_route('profile.edit')->with('success', 'Your profile has been updated.');

  }
}
