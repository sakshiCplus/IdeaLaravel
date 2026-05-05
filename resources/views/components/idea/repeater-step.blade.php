<form method="POST" action="{{route('step.upddate', $step)}}">
  @csrf
  @method('PATCH')
  <div class="flex items-center gap-x-3">
    <label for="btn-step-{{$step->id}}"
           class="cursor-pointer flex gap-2 hover:text-white {{$step->completed ? 'line-through text-muted-foreground':''}} ">
      <button type="submit"
              name="btn-step"
              id="btn-step-{{ $step->id }}"
              class="size-5 flex items-center justify-center rounded-lg text-primary-foreground border
                border-primary {{$step->completed ? 'bg-primary': ''}}">
        &check;
      </button>
      {{ $step->description }}
    </label>
  </div>
</form>
