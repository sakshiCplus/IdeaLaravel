@props(['name', 'title' => ''])

<div
  id="modal-form-container"
  x-data="{ show: false, name: @js($name) }"
  x-show="show"
  @open-modal.window="if($event.detail === name) show = true"
  @close-modal="show = false"
  @keydown.escape.window="show = false"
  x-transition:enter="all ease-out duration-550"
  x-transition:enter-start="-translate-x-100"
  x-transition:enter-end="translate-x-0"
  x-transition:leave="all ease-out duration-250"
  x-transition:leave-start="opacity-100"
  x-transition:leave-end="opacity-0 -translate-x-100"
  class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 backdrop-blur-3xl"
  style="display:none;"
  role="dialog"
  aria-modal="true"
  aria-labelledby="modal-{{ $name }}-title"
  :aria-hidden="!show"
  tabindex="-1"
  :inert="!show"
>
  <x-card is="div" class="shadow-xl max-w-2xl w-full max-h-[80dvh] overflow-auto">
    <div class="flex justify-between items-center">
      <h2 id="modal-{{ $name }}-title" class="text-2xl font-bold mb-4">{{ $title }}</h2>
      <button
        @click="$dispatch('close-modal')"
        class="border border-border rounded-full p-1 cursor-pointer hover:border-red-500/30 hover:bg-red-300/20 hover:text-red-500/80">
        <x-heroicon-c-x-mark
          class="w-6"/>
      </button>
    </div>
    <div class="mt-4">
      {{ $slot }}
    </div>
  </x-card>
</div>
