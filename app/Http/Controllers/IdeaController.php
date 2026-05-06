<?php

    declare(strict_types=1);

    namespace App\Http\Controllers;

    use App\Actions\CreateIdea;
    use App\Http\Requests\StoreIdeaRequest;
    use App\Http\Requests\UpdateIdeaRequest;
    use App\IdeaStatus;
    use App\Models\Idea;
    use Illuminate\Http\Request;
    use Illuminate\Support\Facades\Auth;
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

        #[NoReturn]
        public function store(StoreIdeaRequest $request)
        {
            //dd($request->all());

          (new CreateIdea)->handle($request->safe()->all());
/*
          Auth::user()->ideas()->create($request->validated());


         $idea = Auth::user()->ideas()->create($request->safe()->except('steps', 'image'));


          $idea->steps()->createMany(
            collect($request->steps)->map(
              fn($step)=>['description'=>$step])
          );

          $imagePath = $request->image->store('ideas', 'public');
          $idea->update(['image_path' => $imagePath]);*/

           return to_route('ideas.index')->with('success', 'Idea has been created.');
        }

        public function show(Idea $idea)
        {
            return view('idea.show', ['idea' => $idea]);
        }

        public function edit(Idea $idea)
        {
            return view('idea.edit', ['idea' => $idea]);
        }

        public function update(UpdateIdeaRequest $request, Idea $idea): void
        {
            //
        }

        public function destroy(Idea $idea)
        {
            //!Authorize that is allowed.
            $idea->delete();
            return to_route('ideas.index');
        }
    }
