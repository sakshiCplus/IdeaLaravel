

<a
  href="{{route('ideas.show', $idea->id)}}" {{ $attributes(['class'=>'border  rounded-lg bg-card hover:border-white/20 hover:bg-card/10 hover:shadow-lg shadow-olive-500/30 md:text-sm overflow-hidden group'
])}} >

  <img src="{{$idea->image_path ? asset('storage/' . $idea->image_path) : 'https://placehold.net/default.svg' }}" class="w-full h-48 rounded-t-lg object-cover group-hover:scale-105 transition-transform duration-600 "/>
<div class="p-4">
  <h3 class="text-foreground text-lg mb-2">{{$idea->title}}</h3>

  <x-idea.status-label :status="$idea->status"/>
  <div class="mt-5 line-clamp-3">{{ $idea->description }}</div>
  <div class="mt-4">{{ $idea->created_at->diffForHumans() }}</div>
</div>
</a>
