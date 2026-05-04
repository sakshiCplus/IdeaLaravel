<x-layout.layout title="Editing an idea">
    <h1 class="text-4xl"> Editing {{$idea->title}}</h1>
    <x-form action="{{route('ideas.update', $idea)}}" method="POST" title="" description="">
        @csrf
        @method('PATCH')
        <x-form.field name="title" type="text" label="Name"/>
        <x-form.field name="description" type="text" label="Description"/>
        <div class="flex gap-4 justify-center mt-10">
            <input type="submit" value="Save"
                   class="btn btn-outlined hover:text-blue-500 hover:bg-blue-500/30 hover:border-blue-500/50">
            <a href="{{ route('ideas.index') }}"
               class="btn btn-outlined hover:text-red-500 hover:bg-red-500/30 hover:border-red-500/50">Cancel</a>
        </div>
    </x-form>
</x-layout.layout>
