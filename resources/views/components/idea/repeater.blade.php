<div class="mt-4 space-y-1">
  <h3 class="font-bold text-xl mt-6">{{ $title }}</h3>
  @foreach($variables as $var)
    <div class="border border-border rounded-lg bg-card p-4 md:text-sm">
      @if($content === 'steps')
        <x-idea.repeater-step :step="$var"/>
      @elseif($content === 'links')
        <x-idea.repeater-link :link="$var"/>
      @endif
    </div>
  @endforeach
</div>
