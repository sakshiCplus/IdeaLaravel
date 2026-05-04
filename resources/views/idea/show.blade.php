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

        <div @class(['border border-border rounded-lg bg-card p-4 md:text-sm']) >

            <div class="flex items-center gap-2">
                <x-idea.status-label :status="$idea->status"/>
                <p class="text-xs text-muted-foreground">{{ $idea->created_at->diffForHumans() }}</p>
            </div>

            <div class="mt-5 ">{{ $idea->description }}</div>
        </div>
        @if($idea->links)
            <div class="mt-4">
                <h4 class="text-xl mb-1.5">Links</h4>
                <div class="border border-border rounded-lg bg-card p-4 md:text-sm'">
                    @forelse($idea->links as $link)
                        <a href="{{$link}}"
                           target="_blank"
                           class="text-sm text-green-500/60 flex gap-2 hover:text-primary max-w-fit">
                            <x-heroicon-o-link class="w-4"/>
                            <x-heroicon-o-arrow-top-right-on-square class="w-4"/>
                            {{ $link }}
                        </a>
                    @empty
                        <h3 class="text-3xl text-amber-500">No links at time</h3>
                    @endforelse
                </div>
            </div>
        @endif

    </div>
</x-layout.layout>
