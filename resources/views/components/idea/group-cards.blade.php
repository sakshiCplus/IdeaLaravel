<div class="grid md:grid-cols-2 gap-6">
    @forelse($ideas as $idea)
        <x-idea.card :idea="$idea"/>
    @empty
        <h2 class="text-2xl text-red-500/60 ">No ideas at this time</h2>
    @endforelse
</div>
