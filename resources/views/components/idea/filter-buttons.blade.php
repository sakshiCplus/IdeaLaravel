<div class="flex  gap-2 mb-6 pl-4">
    <a href="/ideas"
        @class(["btn-filter",
        !request('status') || $status === null ?
        "bg-blue-400/50 border-blue-500 pointer-events-none text-blue-200":
        "btn-filter-hover" ])
        {{!request('status') ?  'aria-disabled=true' : ""}} >
        All
        <span class="text-[10px] ml-0.5">( {{ $totalIdeas }} )</span>
    </a>
    @foreach($statuses as $status)
        <a href="/ideas{{request('status') !== $status->value ?"?status=". $status->value : ""}}"
            @class([
                "btn-filter",
                 request('status') === $status->value ? $status->tagColors() :"btn-filter-hover",
            ])>
            <x-heroicon-o-x-mark @class(["w-3 mr-2", 'hidden'=>request('status') !== $status->value ])/>

            {{ $status->label() }}<span class="text-[10px] ml-0.5">( {{ $statusCounts[$status->value] ?? 0 }} )</span>
        </a>
    @endforeach
</div>
