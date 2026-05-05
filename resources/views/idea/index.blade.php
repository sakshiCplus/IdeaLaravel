<x-layout>
  <div class="text-muted-foreground">
    <header class="py-8 md:py-12">
      <h1 class="text-3xl font-bold">Ideas</h1>
      <p class="text-muted-foreground text-sm mt-2"> Capture yor thoughts. Make a plan.</p>
    </header>
    {{-- *** BUTTON OPEN MODAL *** --}}
    <x-card
      x-data
      @click="$dispatch('open-modal', 'create-idea')"
      is="button"
      type="button"
      class="mt-10 cursor-pointer h-32 w-full text-left">
      <p>What's the idea?</p>
    </x-card>

    {{-- *** MAIN CONTENT *** --}}
    <div class="mt-10">
      {{-- *** Filter Buttons *** --}}
      <x-idea.filter-buttons
        :status="$status" :statuses="$statuses"
        :totalIdeas="$totalIdeas" :statusCounts="$statusCounts"/>

      {{-- *** GROUP CARDS DATA ***--}}
      <x-idea.group-cards :ideas="$ideas"/>
    </div>

    {{-- *** MODAL *** --}}
    <x-modal name="create-idea" title="New idea">
      <form
        x-data="{
                status:'pending',
                newLink:'',
                links:[],
                newStep:'',
                steps:[],
                }"
        method="POST"
        action="{{ route('ideas.store') }}"
        enctype="multipart/form-data">
        @csrf

        <div class="space-y-6">
          <x-form.field
            label="Title"
            name="title"
            type="text"
            placeholder="Enter an idea for title"
            required
            autofocus
          />

          <div class="space-y-4">
            <label for="status" class="lablel">Status</label>
            <div class="flex gap-x-4 mt-2">
              @foreach($statuses as $status)
                <button
                  type="button"
                  @click="status = @js($status->value)"
                  class="flex items-center justify-center gap-2 rounded-xl py-1 flex-1  border text-xs cursor-pointer {{ $status->colors() }}"
                  :data-activated="status === @js($status->value)">

                  {{--!!  Take care, variable into x-component directly causes error --}}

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
              placeholder="Describe here your idea ...."/>


              <p id="error-message" class="text-red-500 text-sm mt-2 hidden"></p>

                      <div id="drop-area" class="mt-2 flex justify-center rounded-lg border border-dashed border-border px-6 py-10">
                          <div class="text-center">
                              <svg viewBox="0 0 24 24" fill="currentColor" data-slot="icon" aria-hidden="true" class="mx-auto size-12 text-muted-foreground">
                                  <path d="M1.5 6a2.25 2.25 0 0 1 2.25-2.25h16.5A2.25 2.25 0 0 1 22.5 6v12a2.25 2.25 0 0 1-2.25 2.25H3.75A2.25 2.25 0 0 1 1.5 18V6ZM3 16.06V18c0 .414.336.75.75.75h16.5A.75.75 0 0 0 21 18v-1.94l-2.69-2.689a1.5 1.5 0 0 0-2.12 0l-.88.879.97.97a.75.75 0 1 1-1.06 1.06l-5.16-5.159a1.5 1.5 0 0 0-2.12 0L3 16.061Zm10.125-7.81a1.125 1.125 0 1 1 2.25 0 1.125 1.125 0 0 1-2.25 0Z" clip-rule="evenodd" fill-rule="evenodd" />
                              </svg>
                              <img id="preview" class="mx-auto mb-4 hidden w-40 h-40 object-cover rounded-lg" />
                              <div class="mt-4 flex text-sm/6 text-gray-600">
                                  <label for="image" class="relative cursor-pointer rounded-md bg-transparent font-semibold text-indigo-600/70 focus-within:outline-2 focus-within:outline-offset-2 focus-within:outline-indigo-600 hover:text-indigo-500">
                                      <span>Upload a file</span>
                                      <input id="image-input" type="file" name="image" class="sr-only" accept="image/*" />
                                  </label>
                                  <p class="pl-1">or drag and drop</p>
                              </div>
                              <p class="text-xs/5 text-gray-600">PNG, JPG, GIF, SVG up to 5MB</p>
                          </div>
                      </div>








            {{--************* STEPS FROM HERE ********************--}}
            <x-form.repeater
              element="step"
              legend="Actionable Steps"
              placeholder="What needs to be done?"
            />

            {{--******************* LINKS FROM HERE ********************--}}
            <x-form.repeater
              element="link"
              legend="Reference Links"
              placeholder="http://example.com"
            />
          </div>

        </div>
        <div class="flex justify-end gap-x-5 mt-4 pr-4">
          <button type="button" @click="$dispatch('close-modal')"
                  class="btn btn-outlined font-bold hover:text-red-500/70 hover:font-extrabold">
            Cancel
          </button>
          <button type="submit" class="btn">Create</button>
        </div>
      </form>
    </x-modal>
  </div>
</x-layout>
<script>
    const dropArea = document.getElementById("drop-area")
    const fileInput = document.getElementById("image-input")
    const preview = document.getElementById("preview")
    const array = ["dragenter", "dragover", "dragleave", "drop"]
    const errorMsg = document.getElementById("error-message")
    const svg = dropArea.querySelector("svg")
    const maxSize = 5 * 1024 * 1024
    const maxWidth = 1920
    const maxHeight = 1080


    function showError(message) {
        if (!errorMsg) return;
        errorMsg.textContent = message;
        errorMsg.classList.remove("hidden");
        preview.src = "";
        preview.classList.add("hidden")
    }

    function clearError() {
        if (!errorMsg) return;
        errorMsg.classList.add("hidden");
    }

    function resetInput() {
        fileInput.value = "";
    }



    array.forEach(eventName => {
        dropArea.addEventListener(eventName, e => e.preventDefault())
    })

    dropArea.addEventListener("drop", (e) => {
        const file = e.dataTransfer.files[0]
        showPreview(file)
    })

    dropArea.addEventListener("click", () => {
        fileInput.click()
    })

    dropArea.addEventListener("dragover", () => {
        dropArea.classList.add("bg-gray-100/5", "border-white/30")
    })

    dropArea.addEventListener("dragleave", () => {
        dropArea.classList.remove("bg-gray-100/5", "border-white/30")
    })

    fileInput.addEventListener("change", () => {
        const file = fileInput.files[0]
        showPreview(file)
    })
    function showPreview(file) {
        if (!file) return;

        if (!file.type.startsWith("image/")) {
            showError("Only file images are allowed");
            resetInput();
            return;
        }

        const reader = new FileReader();

        reader.onload = function (e) {
            const img = new Image();

            img.onload = function () {
                const width = img.width;
                const height = img.height;

                if (width > maxWidth || height > maxHeight) {
                    showError(`The image is bigger than is allowed : ${maxWidth}x${maxHeight}px`);
                    resetInput();
                    return;
                }

                preview.src = e.target.result;
                preview.classList.remove("hidden")

                if (svg) svg.classList.add("hidden");

                clearError()
            }
            img.src = e.target.result;

        }

        reader.readAsDataURL(file);
    }



</script>
