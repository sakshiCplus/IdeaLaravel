<?php

declare(strict_types=1);

namespace App\Actions;

use App\Models\Idea;
use App\Models\User;
use Illuminate\Container\Attributes\CurrentUser;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use function Amp\Http\Server\redirectTo;

// use Illuminate\Support\Facades\Auth;

class UpdateIdea
{
  public function __construct(#[CurrentUser()] protected User $user)
  {
    //
  }


  public function handle(array $attributes, Idea $idea): RedirectResponse
  {
    $data = collect($attributes)->only([
      'title', 'description', 'status', 'links',
    ])->toArray();

    if ($attributes['image'] ?? false) {
      $data['image_path'] = $attributes['image']->store('ideas', 'public');
    }

    $steps = collect($attributes['steps'] ?? [])->map(fn ($step) => ['description' => $step]);

    DB::transaction(function () use ($idea, $data, $steps) {
      $idea->update($data);
      $idea->steps()->delete();
      $idea->steps()->createMany($steps);
    });

    return to_route('ideas.show', $idea)->with('success', 'Idea updated.');
  }
}
