<x-layout>
    <div class="text-muted-foreground">
        <header class="py-8 md:py-12">
            <h1 class="text-3xl font-bold">Ideas</h1>
            <p class="text-muted-foreground text-sm mt-2"> Capture yor thoughts. Make a plan.</p>
        </header>
        <x-card
            x-data
            @click="$dispatch('open-modal', 'create-idea')"
            is="button"
            type="button"
            class="mt-10 cursor-pointer h-32 w-full text-left">
            <p>What's the idea?</p>
        </x-card>

        <div class="mt-10">
            {{--  Filter Buttons--}}
            <x-idea.filter-buttons
                :status="$status" :statuses="$statuses"
                :totalIdeas="$totalIdeas" :statusCounts="$statusCounts"/>

            {{--  Group cards data--}}
            <x-idea.group-cards :ideas="$ideas"/>

        </div>

        <x-modal name="create-idea" title="New idea">
            <form
                x-data="{status:'pending'}"
                method="POST" action="{{ route('ideas.store') }}">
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
                                  :data-activated="status === @js($status->value)"
                                >
                                  {{--!!  Take care, variable into x-component directly causes error --}}
                                    <span
                                          :class="status === @js($status->value) ? 'w-5 visible ' : 'w-0 invisible'">
                                        <x-heroicon-o-check-badge />
                                    </span>
                                    {{ $status->label() }}
                                </button>
                            @endforeach
                                <input type="hidden" name="status" id="status" x-bind:value="status" />
                                <x-form.error name="status"  />
                        </div>
                        <x-form.field
                            label="Description"
                            name="description"
                            type="textarea"
                            placeholder="Describe here your idea ...." />
                    </div>
                </div>
                <div class="flex justify-end gap-x-5 mt-4 pr-4">
                    <button type="button"  @click="$dispatch('close-modal')"
                            class="btn btn-outlined font-bold hover:text-red-500/70 hover:font-extrabold">
                        Cancel
                    </button>
                    <button type="submit" class="btn">Create</button>
                </div>
            </form>
        </x-modal>
    </div>
</x-layout>
