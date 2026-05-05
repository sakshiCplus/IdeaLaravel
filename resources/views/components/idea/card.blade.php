<a
  href="{{route('ideas.show', $idea->id)}}" {{ $attributes(['class'=>'border border-border rounded-lg bg-card p-4 hover:border-white/20 hover:bg-card/10 hover:shadow-lg shadow-olive-500/30 md:text-sm'])}} >
  <h3 class="text-foreground text-lg mb-2">{{$idea->title}}</h3>

  <x-idea.status-label :status="$idea->status"/>

  <div class="mt-5 line-clamp-3">{{ $idea->description }}</div>
  <div class="mt-4">{{ $idea->created_at->diffForHumans() }}</div>
</a>
