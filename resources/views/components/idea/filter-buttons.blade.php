<div class="flex  gap-2 mb-6 pl-4">
    <a href="/ideas"
        @class(["btn-filter",
        'bg-blue-400/50 border-blue-500 pointer-events-none text-blue-200' => !request('status') || $status === null,
        "btn-outlined border-border" => request()->has('status')])
        {{!request('status')?  'aria-disabled=true' : ""}}
    >
        All <span class="text-[10px] ml-0.5">( {{ $totalIdeas }} )</span>
    </a>

    @foreach($statuses as $status)
        <a href="/ideas{{request('status') !== $status->value ?"?status=". $status->value : ""}}"
            @class([
                "btn-filter",
                "border-border" => request('$status') !== $status->value,
                $status->colors() => request('status') === $status->value
            ])
        >
            <x-heroicon-o-x-mark @class(["w-3 mr-2", 'hidden'=>request('status') !== $status->value ])/>

            {{ $status->label() }}<span class="text-[10px] ml-0.5">( {{ $statusCounts[$status->value] ?? 0 }} )</span>
        </a>
    @endforeach
</div>
