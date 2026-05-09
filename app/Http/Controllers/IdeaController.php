<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Actions\CreateIdea;
use App\Actions\UpdateIdea;
use App\Http\Requests\IdeaRequest;
use App\IdeaStatus;
use App\Models\Idea;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use JetBrains\PhpStorm\NoReturn;

class IdeaController extends Controller
{

  public function index(Request $request)
  {
    $statuses = IdeaStatus::cases();
    $user = Auth::user();
    $ideasQuery = $user->ideas();
    $totalIdeas = $ideasQuery->count();

    $statusCounts = $user
      ->ideas()
      ->selectRaw('status, count(*) as total')
      ->groupBy('status')
      ->pluck('total', 'status');

    /*? Case One
     $status = $request->status;
     if (!in_array($status, array_column(IdeaStatus::cases(), 'values'))) {
        $status = null;
    }
    */

    /*? Case Two - With a static function in IdeaStatus.php
    $status = $request->status;
    if(!in_array($status, IdeaStatus::values())){
       $status = null;
    }
    */

    // ! This code fails when not status in url
    // ! $status = IdeaStatus::tryFrom($request->status)?->value;

    /*** -- Best Choice -- ***/
    $status = IdeaStatus::tryFrom($request->status ?? '');

    $ideas = $ideasQuery
      ->when($status, fn($query, $status) => $query->where('status', $status))
      ->latest()
      ->get();

    return view('idea.index', [
      'statuses' => $statuses,
      'ideas' => $ideas,
      'ideasQuery' => $ideasQuery,
      'statusCounts' => $statusCounts,
      'totalIdeas' => $totalIdeas,
      'status' => $status,
    ]);
  }

  public function create(): void
  {
    //
  }

  /**
   * @throws \Throwable
   */
  #[NoReturn]
  public function store(IdeaRequest $request, CreateIdea $action)
  {

    $action->handle($request->safe()->all());

    return to_route('ideas.index')->with('success', 'Idea has been created.');
  }

  public function show(Idea $idea)
  {
    // Gate::authorize('workWith', $idea);

    $statuses = IdeaStatus::cases();
    $status = IdeaStatus::tryFrom($request->status ?? '');
    return view('idea.show',
      ['idea' => $idea,
        'statuses' => $statuses,
        'status' => $status,
      ]);
  }

  public function edit(Idea $idea)
  {
    return view('idea.edit', ['idea' => $idea]);
  }

  public function destroy(Idea $idea)
  {
    $idea->delete();
    return to_route('ideas.index');
  }

  public function destroyImage(Idea $idea)
  {
    Storage::disk('public')->delete($idea->image_path);
    $idea->update(['image_path' => null]);
    return back();
  }

  public function update(IdeaRequest $request, Idea $idea, UpdateIdea $action)
  {
    return $action->handle($request->safe()->all(), $idea);
  }
}
