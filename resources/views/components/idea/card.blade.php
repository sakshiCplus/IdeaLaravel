<a
  href="{{route('ideas.show', $idea->id)}}" {{ $attributes(['class'=>'border border-border rounded-lg bg-card hover:border-white/20 hover:bg-card/10 hover:shadow-lg shadow-olive-500/30 md:text-sm'])}} >

    <div class="w-full h-48 bg-cover bg-center rounded-t-lg overflow-hidden "
         style="background-image: url('{{$idea->image_path ? asset('storage/' . $idea->image_path) : 'https://static.vecteezy.com/system/resources/previews/036/676/345/non_2x/picture-creative-icon-design-vector.jpg'}}');  background-size: 100% 100%; ">

    </div>
{{--  <img src="{{$idea->image_path ? asset('storage/' . $idea->image_path) : 'https://placehold.co/600x400/orange/white' }}" class="w-full h-50 object-cover aspect-video"/>--}}
<div class="p-4">
  <h3 class="text-foreground text-lg mb-2">{{$idea->title}}</h3>

  <x-idea.status-label :status="$idea->status"/>

  <div class="mt-5 line-clamp-3">{{ $idea->description }}</div>
  <div class="mt-4">{{ $idea->created_at->diffForHumans() }}</div>
</div>
</a>
