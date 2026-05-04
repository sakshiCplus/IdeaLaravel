<x-layout>
    <div class="text-muted-foreground">
        <header class="py-8 md:py-12">
            <h1 class="text-3xl font-bold">Ideas</h1>
            <p class="text-muted-foreground text-sm mt-2"> Capture yor thoughts. Make a plan.</p>
        </header>
        <div class="mt-10">
            {{--  Filter Buttons--}}
            <x-idea.filter-buttons
                :status="$status" :statuses="$statuses"
                :totalIdeas="$totalIdeas" :statusCounts="$statusCounts"/>

            {{--  Group cards data--}}
            <x-idea.group-cards :ideas="$ideas"/>

        </div>
    </div>
</x-layout>
