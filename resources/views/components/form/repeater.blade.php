
@props([
    'legend',
    'element',
    'placeholder',
    'dataType' => 'text',
    'autocomplete' =>null,
])

@php
 $items = $element.'s';
 $newItem = 'new'.ucwords($element);
 if($element === 'link'){
   $dataType = 'url';
   $autocomplete = "autocomplete=url spellcheck=false";
 }
 @endphp

<div>
  <fieldset class="space-y-3">
    <legend class="label">{{ $legend }}</legend>

    <template x-for="(item, index) in {{ $items }}" :key="index">
      <div class="flex gap-x-2 items-center">
        <input
          name="{{ $items }}[]"
          x-model="{{ $items }}[index]"
          class="input"
        />

        <button
          type="button"
          aria-label="Remove {{ $element }}"
          x-on:click="{{ $items }}.splice(index, 1)"
          class="form-muted-icon"
        >
          <x-heroicon-c-x-mark class="w-4"/>
        </button>
      </div>
    </template>

    <div class="flex gap-x-2 items-center">
      <input
        x-model="{{ $newItem }}"
        type="{{$dataType}}"
        id="new-{{ $element }}"
        data-test="new-{{ $element }}"
        placeholder="{{ $placeholder }}"
        data-control
        {{ $autocomplete }}
        class="input flex-1"
        spellcheck="false"
      />

      <button
        type="button"
        @click="
           if ('{{ $element }}' !== 'link') {
            {{ $items }}.push({{ $newItem }}.trim());
            {{ $newItem }} = '';
            return;
        }

          const val = {{ $newItem }}.trim();
          if (!/^https?:\/\/.+$/i.test(val)) {
              alert('URL inválida');
              return;
          }
          {{ $items }}.push(val);
          {{ $newItem }} = '';
       "
        :disabled="!{{$newItem}}.trim().length"
        data-plus
      class="
      border border-border rounded-full p-1 group cursor-pointer
      enabled:hover:border-green-500/30 enabled:hover:bg-green-300/20
      disabled:cursor-not-allowed! enabled:hover:text-green-500/80">
      <x-heroicon-c-x-mark class="w-4 rotate-45"/>
      </button>





    </div>
  </fieldset>
</div>
