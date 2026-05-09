@php use App\IdeaStatus; @endphp
@props(['idea' => new App\Models\Idea() ,
        'statuses' => IdeaStatus::cases()
        ])
<x-modal name="{{$idea->exists ? 'edit-idea' : 'create-idea'}}" title="{{ $idea->exists ? 'Edit Idea' : 'New Idea' }}">
  <form
    x-data="{
                status:@js(old('status',$idea->status->value)),
                newLink:'',
                links:@js(old('links',$idea->links?? [])),
                newStep:'',
                steps:@js(old('steps',$idea->steps->map(fn($step)=>$step->description)))
                }"
    method="POST"
    action="{{$idea->exists ? route('ideas.update',$idea ) : route('ideas.store',) }}"
    enctype="multipart/form-data">
    @csrf
    @if($idea->exists)
      @method('PATCH')
    @endif
    <div class="space-y-6">
      <x-form.field
        label="Title"
        name="title"
        type="text"
        placeholder="Enter an idea for title"
        required
        autofocus
        value="{{$idea->title}}"
      />

      <div class="space-y-4">
        <label for="status" class="lablel">Status</label>
        <div class="flex gap-x-4 mt-2">
          @foreach( $statuses as $status)
            <button
              type="button"
              @click="status = @js($status->value)"
              class="flex items-center justify-center gap-2 rounded-xl py-1 flex-1 border text-xs cursor-pointer {{ $status->tagColors() }}"
              :data-activated="status === @js($status->value)">

              {{--!!  Take care, variable inside x-component directly causes error --}}

              <span
                :class="status === @js($status->value) ? 'w-5 visible ' : 'w-0 invisible'">
                    <x-heroicon-o-check-badge/>
                  </span>
              {{ $status->label() }}
            </button>
          @endforeach
          <input type="hidden" name="status" id="status" x-bind:value="status"/>

          <x-form.error name="status"/>
        </div>
        <x-form.field
          label="Description"
          name="description"
          type="textarea"
          value="{{$idea->description}}"
          required
          placeholder="Describe here your idea ....">
          {{ $idea->description }}
        </x-form.field>
      </div>

      <p id="error-message" class="text-red-500 text-sm mt-2 hidden"></p>

      <div id="drop-area"
           class="mt-2 flex justify-center rounded-lg border border-dashed border-border px-6 py-10">
        <div class="text-center">
          @if ($idea->image_path)
            <img src="{{ asset('storage/' . $idea->image_path) }}" class="w-40" alt="{{ $idea->title }}">
          @else
            <svg viewBox="0 0 24 24" fill="currentColor" data-slot="icon" aria-hidden="true"
                 class="mx-auto size-12 text-muted-foreground ">
              <path
                d="M1.5 6a2.25 2.25 0 0 1 2.25-2.25h16.5A2.25 2.25 0 0 1 22.5 6v12a2.25 2.25 0 0 1-2.25 2.25H3.75A2.25 2.25 0 0 1 1.5 18V6ZM3 16.06V18c0 .414.336.75.75.75h16.5A.75.75 0 0 0 21 18v-1.94l-2.69-2.689a1.5 1.5 0 0 0-2.12 0l-.88.879.97.97a.75.75 0 1 1-1.06 1.06l-5.16-5.159a1.5 1.5 0 0 0-2.12 0L3 16.061Zm10.125-7.81a1.125 1.125 0 1 1 2.25 0 1.125 1.125 0 0 1-2.25 0Z"
                clip-rule="evenodd" fill-rule="evenodd"/>
            </svg>
          @endif

          <img id="preview" class="mx-auto mb-4 hidden w-40 h-40 object-cover rounded-lg"/>
          <div class="mt-4 flex text-sm/6 text-gray-600">
            <label for="image"
                   class="relative cursor-pointer rounded-md bg-transparent font-semibold text-indigo-600/70 focus-within:outline-2 focus-within:outline-offset-2 focus-within:outline-indigo-600 hover:text-indigo-500">
              <span>Upload a file</span>
              <input id="image-input" type="file" name="image" class="sr-only"
                     accept="image/*"/>
            </label>
            <p class="pl-1">or drag and drop</p>
          </div>
          <p class="text-xs/5 text-gray-600">PNG, JPG, GIF, SVG up to 5MB</p>
        </div>
      </div>
      @if($idea->image_path)
        <div class="w-full text-center">
          <button type="submit" class="btn btn-outlined h-10 w-content" form="delete-image-form">Remove Image</button>
        </div>
      @endif
      {{--^ ************* STEPS FROM HERE ********************--}}
      <x-form.repeater
        element="step"
        legend="Actionable Steps"
        placeholder="What needs to be done?"
      />

      {{-- ^******************* LINKS FROM HERE ********************--}}
      <x-form.repeater
        element="link"
        legend="Reference Links"
        placeholder="http://example.com"
      />
    </div>
    </div>
    <div class="flex justify-end gap-x-5 mt-4 pr-4">
      {{-- ^ BOTONES  ***  --}}

      {{--  info buttons  --}}
      <button
        id="warning"
        class="bg-green-300/20 w-fit border border-green-600/50 px-2 py-1 rounded-md text-green-500 pointer-events-none disabled:hidden"
        disabled>
        🟢 &nbsp; Don't forget push plus button to save &nbsp; 🟢 {{-- can change text but don't remove  --}}
      </button>
      <button
        id="warn-steps"
        class="bg-red-300/20 w-fit border border-red-600/50 px-2 py-1 rounded-md text-red-500 pointer-events-none disabled:hidden"
        disabled>
        🟡 this is the links and steps warn 🟡
      </button>

      {{-- Action Buttons  --}}
      <button
        type="button"
        @click="$dispatch('close-modal')"
        class="btn btn-outlined font-bold hover:text-red-500/70 hover:font-extrabold"
      >
        Cancel
      </button>
      <button id="action-button"
              type="submit"
              class="btn disabled:cursor-not-allowed disabled:opacity-50"
            disabled
      >
        {{ $idea->exists ? "Edit Idea" : "Create Idea" }}
      </button>
    </div>
  </form>

{{-- ^  IMAGE FORM--}}
  @if($idea->image_path)
    <form method="POST" action="{{route('ideas.destroyImage',$idea)}}" id="delete-image-form">
      @csrf
      @method('DELETE')
    </form>
  @endif
</x-modal>

@vite(['resources/js/uploader.js'])
