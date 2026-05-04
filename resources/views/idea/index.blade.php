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
            <p>Que es lo próximo</p>
        </x-card>

        <div class="mt-10">
            {{--  Filter Buttons--}}
            <x-idea.filter-buttons
                :status="$status" :statuses="$statuses"
                :totalIdeas="$totalIdeas" :statusCounts="$statusCounts"/>

            {{--  Group cards data--}}
            <x-idea.group-cards :ideas="$ideas"/>

        </div>

        <x-modal name="create-idea" title="New idea" >
            <p>Slot content</p>
        </x-modal>
    </div>
</x-layout>
