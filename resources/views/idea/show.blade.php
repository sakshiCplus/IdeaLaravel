<x-layout.layout :title="$idea->title">
  <div class="font-bold max-w-4xl mx-auto">
    <div class="flex justify-between items-center mb-4">
      <a href="{{route('ideas.index')}}" class="flex items-center gap-2 text-sm font-medium">
        <x-heroicon-o-arrow-small-left class="w-6"/>
        Back to Ideas
      </a>
      <div class="gap-x-3 flex items-center">
        <a href="{{route('ideas.edit', $idea)}}" class="btn btn-outlined">
          <x-heroicon-o-arrow-top-right-on-square class="w-4"/>
          Edit
        </a>
        <form action="{{route('ideas.destroy', $idea->id)}}" method="POST">
          @csrf
          <button type="submit" class="btn btn-outlined hover:text-red-500">Delete</button>
        </form>
      </div>

    </div>
    <h3 class="text-foreground text-lg mb-3">{{$idea->title}}</h3>

      @if($idea->image_path)

        {{--  <div class="rounded-lg overflow-hidden w-full h-[30rem] bg-cover bg-center"
               style="background-image: url('{{ asset('storage/' . $idea->image_path) }}');">
          </div>--}}
<div class="rounded-lg overflow-hidden ">
           <img src="{{asset('storage/'.$idea->image_path)}}" alt=""  class="w-2/3 mx-auto mb-2 rounded-lg">
          </div>
      @endif

    <div @class(['border border-border rounded-lg bg-card p-4 md:text-sm']) >
      <div class="flex items-center gap-2">
        <x-idea.status-label :status="$idea->status"/>
        <p class="text-xs text-muted-foreground">{{ $idea->created_at->diffForHumans() }}</p>
      </div>

      <div class="mt-5 ">{{ $idea->description }}</div>
    </div>

    @if($idea->steps->count())
      <x-idea.repeater :variables="$idea->steps" title="Actionable Steps" :content="'steps'"/>
    @endif
    @if($idea->links->count())
      <x-idea.repeater :variables="$idea->links" title="Idea Links" :content="'links'"/>
    @endif

  </div>
</x-layout.layout>
