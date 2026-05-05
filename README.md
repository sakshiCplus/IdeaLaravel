<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>



# Changes in this tag

> # 1️⃣ 
> ### ✅  Create  file resources/views/components/form/repeater.blade.php
>

> # 2️⃣
> ### in  resources/views/idea/index.blade.php 
> 
> ## Replace: 👇🏻

 ``` html  
 
           {{--************* STEPS FROM HERE ********************--}}
            <div>
              <fieldset class="space-y-3">
                <legend class="label">Actionable Steps</legend>
                <template x-for="(step, index) in steps">
                  <div class="flex gap-x-2 items-center">
                    <input name="steps[]"
                           x-model="step" class="input"/>
                    <button type="button"
                            aria-label="Remove link"
                            @click="steps.splice(index,1)"
                            class="form-muted-icon">

                      <x-heroicon-c-x-mark
                        class="w-4"/>
                    </button>
                  </div>
                </template>

                <div class="flex gap-x-2 items-center">
                  <input
                    x-model="newStep"
                    id="new-step"
                    data-test="new-step"
                    placeholder="What needs to bed done?"
                    class="input flex-1"
                    spellcheck="false"
                  />
                  <button
                    type="button"
                    @click="steps.push(newStep.trim()); newStep = '';"
                    :disabled="newStep.trim().length <= 11"
                    class="border border-border rounded-full p-1 group cursor-pointer enabled:hover:border-green-500/30 enabled:hover:bg-green-300/20 disabled:cursor-not-allowed! enabled:hover:text-green-500/80"
                    aria-label="Add a new link">
                    <x-heroicon-c-x-mark
                      class="w-4 rotate-45"/>
                  </button>
                </div>
              </fieldset>
            </div>

            {{--******************* LINKS FROM HERE ********************--}}
            <div>
              <fieldset class="space-y-3">
                <legend class="label">Links</legend>
                <template x-for="(link, index) in links">
                  <div class="flex gap-x-2 items-center">
                    <input name="links[]"
                           x-model="link" class="input"/>
                    <button type="button"
                            aria-label="Remove link"
                            @click="links.splice(index,1)"
                            class="form-muted-icon">

                      <x-heroicon-c-x-mark
                        class="w-4"/>
                    </button>
                  </div>
                </template>

                <div class="flex gap-x-2 items-center">
                  <input
                    x-model="newLink"
                    type="url"
                    id="new-link"
                    placeholder="http://example.com"
                    autocomplete="url"
                    class="input flex-1"
                    spellcheck="false"
                  />
                  <button
                    type="button"
                    @click="links.push(newLink.trim()); newLink = '';"
                    :disabled="newLink.trim().length <= 11"
                    class="border border-border rounded-full p-1 group cursor-pointer enabled:hover:border-green-500/30 enabled:hover:bg-green-300/20 disabled:cursor-not-allowed! enabled:hover:text-green-500/80"
                    aria-label="Add a new link">
                    <x-heroicon-c-x-mark
                      class="w-4 rotate-45"/>
                  </button>
                </div>
              </fieldset>
            </div>
          </div>
```


> 
>  ## For: 👇🏻
```html
  {{--  resources/views/idea/index.blade.php --}}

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
````

> ## 3️⃣ Better Image Upload showing image before upload 🖼️
> 
